<?php

namespace App\Http\Controllers;

use App\Models\LoggedHistory;
use App\Models\Notification;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Property; 
use App\Models\Type;
use App\Models\Maintainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * This is the function that handles the GET /users route.
     */
    public function index()
    {
        if (\Auth::user()->type == 'super admin') {
            // Super Admin sees all owners
            $users = User::where('type', 'owner')->get();
        } elseif (\Auth::user()->can('manage user')) {
            // Owner/Manager sees users under their parent_id, excluding super admin
            $users = User::where('parent_id', parentId())->where('type', '!=', 'super admin')->get();
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }

        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!\Auth::user()->can('create user')) {
             return redirect()->back()->with('error', __('Permission Denied.'));
        }

        // --- CHANGE HERE: Exclude 'tenant' AND 'artisan' roles ---
        $excludedRoles = ['tenant', 'artisan']; 
        $userRoles = Role::where('parent_id', parentId())->whereNotIn('name', $excludedRoles)->get()->pluck('name', 'id');
        // --------------------------------------------------------
        
        // The following variables were only needed for Artisan creation, 
        // but we'll leave them defined as null/empty for now to avoid breaking other logic, 
        // though they won't be used in the updated Blade file above.
        $defaultRoleId = null;
        $properties = Property::where('parent_id', parentId())->pluck('name', 'id')->toArray();
        $trades = Type::where('parent_id', parentId())
                      ->where('type', 'maintainer_type') 
                      ->pluck('title', 'id')
                      ->toArray();

        // The Blade view now only uses $userRoles for role selection.
        return view('user.create', compact('userRoles', 'properties', 'trades', 'defaultRoleId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (\Auth::user()->can('create user')) {
            if (\Auth::user()->type == 'super admin') {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'name' => 'required',
                        'email' => 'required|email|unique:users',
                        'password' => 'required|min:6',
                    ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $user = new User();
                $user->first_name = $request->name;
                $user->email = $request->email;
                $user->email_verified_at = now();
                $user->password = \Hash::make($request->password);
                $user->phone_number = $request->phone_number;
                $user->type = 'owner';
                $user->lang = 'english';
                $user->subscription = 1;
                $user->email_verified_at = now();
                $user->parent_id = parentId();
                $user->save();
                $userRole = Role::findByName('owner');
                $user->assignRole($userRole);

                defaultTenantCreate($user->id);
                defaultMaintainerCreate($user->id); 
                defultTemplate($user->id);

                $module = 'owner_create';
                $setting = settings();
                $errorMessage='';
                if (!empty($user)) {
                    $data['subject'] = 'New User Created';
                    $data['module'] = $module;
                    $data['password'] = $request->password;
                    $data['name'] = $request->name;
                    $data['email'] = $request->email;
                    $data['url'] = env('APP_URL');
                    $data['logo'] = $setting['company_logo'];
                    $to = $user->email;
                    $response = commonEmailSend($to, $data);
                    if ($response['status'] == 'error') {
                        $errorMessage=$response['message'];
                    }
                }

                return redirect()->route('users.index')->with('success', __('User successfully created.').'</br>'.$errorMessage);
            } else {

                // --- OWNER/MANAGER CREATION LOGIC ---

                // Find the role name based on the submitted role ID
                $userRole = Role::findById($request->role);
                // Check if the role is 'artisan'
                $isArtisan = $userRole && $userRole->name == 'artisan';

                $validationRules = [
                    'first_name' => 'required',
                    'last_name' => 'required',
                    'email' => 'required|email|unique:users',
                    'password' => 'required|min:6',
                    'role' => 'required',
                ];

                // CONDITIONAL VALIDATION FOR ARTISAN/MAINTAINER
                if ($isArtisan) {
                    $validationRules['property_id'] = 'required'; 
                    $validationRules['trade_id'] = 'required'; 
                }

                $validator = \Validator::make($request->all(), $validationRules);
                
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $ids = parentId();
                $authUser = \App\Models\User::find($ids);
                $totalUser = $authUser->totalUser();
                $subscription = Subscription::find($authUser->subscription);
                if ($totalUser >= $subscription->user_limit && $subscription->user_limit != 0) {
                    return redirect()->back()->with('error', __('Your user limit is over, please upgrade your subscription.'));
                }

                $user = new User();
                $user->first_name = $request->first_name;
                $user->last_name = $request->last_name;
                $user->email = $request->email;
                $user->phone_number = $request->phone_number;
                $user->password = \Hash::make($request->password);
                $user->email_verified_at = now();
                $user->type = $userRole->name;
                $user->profile = 'avatar.png';
                $user->lang = 'english';
                $user->parent_id = parentId();

                // CONDITIONAL FIELD ASSIGNMENT FOR ARTISAN/MAINTAINER (Saving to the users table)
                if ($isArtisan) {
                    $user->property_id = $request->property_id;
                    $user->trade_id = $request->trade_id; 
                    
                    // CRITICAL: Force type to 'maintainer' in the users table for consistency
                    $user->type = 'maintainer'; 
                }
                
                $user->save();
                $user->assignRole($userRole);

                // --- CRITICAL ADDITION: Create record in the Maintainer table ---
                if ($isArtisan) {
                    Maintainer::create([
                        'user_id' => $user->id,
                        'property_id' => $request->property_id,
                        'type_id' => $request->trade_id, // Trade ID is stored as type_id in Maintainer
                        'parent_id' => parentId(),
                    ]);
                }
                // -----------------------------------------------------------------

                $module = 'user_create';
                $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
                
                $setting = settings();
                $errorMessage = '';

                if (!empty($notification)) {
                    // Ensure password is set if notification exists
                    $notification->password = $request->password; 
                }
                
                if (!empty($notification) && $notification->enabled_email == 1) {
                    $notification_responce = MessageReplace($notification, $user->id);
                    $data['subject'] = $notification_responce['subject'];
                    $data['message'] = $notification_responce['message'];
                    $data['module'] = $module;
                    $data['password'] = $request->password;
                    $data['logo'] = $setting['company_logo'];
                    $to = $user->email;

                    $response = commonEmailSend($to, $data);
                    if ($response['status'] == 'error') {
                        $errorMessage=$response['message'];
                    }
                }

                return redirect()->route('users.index')->with('success', __('User successfully created.'). '</br>'.$errorMessage);
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        $user = User::findOrFail($id);
        // FIX: Only exclude 'tenant' from the edit dropdown, allowing 'artisan' to be edited.
        $excludedRoles = ['tenant']; 
        $userRoles = Role::where('parent_id', '=', parentId())->whereNotIn('name', $excludedRoles)->get()->pluck('name', 'id');

        // NEW: Fetch properties and trades for edit form if Artisan
        $properties = Property::where('parent_id', parentId())->pluck('name', 'id')->toArray();
        $trades = Type::where('parent_id', parentId())
                      ->where('type', 'maintainer_type')
                      ->pluck('title', 'id')
                      ->toArray();

        return view('user.edit', compact('user', 'userRoles', 'properties', 'trades'));
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit user')) {
            if (\Auth::user()->type == 'super admin') {
                $user = User::findOrFail($id);

                $validator = \Validator::make(
                    $request->all(),
                    [
                        'name' => 'required',
                        'email' => 'required|email|unique:users,email,' . $id,
                    ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();
                    return redirect()->back()->with('error', $messages->first());
                }
                $userData = $request->all();
                $userData['first_name'] = $userData['name'];
                $user->fill($userData)->save();
                return redirect()->route('users.index')->with('success', 'User successfully updated.');
            } else {
                
                $userRole = Role::findById($request->role);
                // Check if the submitted role is 'artisan'
                $isArtisan = $userRole && $userRole->name == 'artisan';

                $validationRules = [
                    'first_name' => 'required',
                    'last_name' => 'required',
                    'email' => 'required|email|unique:users,email,' . $id,
                    'role' => 'required',
                ];

                // CONDITIONAL VALIDATION FOR ARTISAN/MAINTAINER
                if ($isArtisan) {
                    $validationRules['property_id'] = 'required'; 
                    $validationRules['trade_id'] = 'required';
                }

                $validator = \Validator::make($request->all(), $validationRules);
                
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }
                
                $user = User::findOrFail($id);
                $user->first_name = $request->first_name;
                $user->last_name = $request->last_name;
                $user->email = $request->email;
                $user->phone_number = $request->phone_number;
                
                $user->type = $userRole->name;

                // CONDITIONAL FIELD ASSIGNMENT FOR ARTISAN/MAINTAINER
                if ($isArtisan) {
                    // Update property and trade ID on the User model
                    $user->property_id = $request->property_id;
                    $user->trade_id = $request->trade_id;
                    
                    // CRITICAL: Force type to 'maintainer' in the users table for consistency
                    $user->type = 'maintainer'; 
                    
                    // Update or create the Maintainer record
                    Maintainer::updateOrCreate(
                        ['user_id' => $user->id, 'parent_id' => parentId()],
                        [
                            'property_id' => $request->property_id,
                            'type_id' => $request->trade_id,
                        ]
                    );

                } else {
                    // If the user role changes FROM Artisan/Maintainer to something else, 
                    // remove the Maintainer record and clear user fields 
                    Maintainer::where('user_id', $user->id)->delete();
                    $user->property_id = null;
                    $user->trade_id = null;
                }

                $user->save();
                // Sync the user's role
                $user->roles()->sync($userRole);
                return redirect()->route('users.index')->with('success', 'User successfully updated.');
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function destroy($id)
    {

        if (\Auth::user()->can('delete user')) {
            $user = User::find($id);
            $user->delete();
            // Delete associated Maintainer record if it exists
            Maintainer::where('user_id', $id)->delete();

            return redirect()->route('users.index')->with('success', __('User successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function loggedHistory()
    {
        $ids = parentId();
        $authUser = \App\Models\User::find($ids);
        $subscription = \App\Models\Subscription::find($authUser->subscription);

        if (\Auth::user()->can('manage logged history') && $subscription->enabled_logged_history == 1) {
            $histories = LoggedHistory::where('parent_id', parentId())->get();
            return view('logged_history.index', compact('histories'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function loggedHistoryShow($id)
    {
        if (\Auth::user()->can('manage logged history')) {
            $histories = LoggedHistory::find($id);
            return view('logged_history.show', compact('histories'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function loggedHistoryDestroy($id)
    {
        if (\Auth::user()->can('delete logged history')) {
            $histories = LoggedHistory::find($id);
            $histories->delete();
            return redirect()->back()->with('success', 'Logged history succefully deleted.');
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
}