<?php

namespace App\Http\Controllers;

use App\Models\NoticeBoard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NoticeBoardController extends Controller
{

    /**
     * Retrieves and filters notices based on user role and company ownership.
     */
    public function index()
    {
        $user = Auth::user();
        $userRole = strtolower($user->type); // e.g., 'maintainer'

        // Map the user's type ('maintainer') to the target role used in the database ('artisan')
        $targetRoleForQuery = ($userRole === 'maintainer') ? 'artisan' : $userRole;

        $notices = NoticeBoard::query();

        // Super Admin sees all posts, no filtering needed here.
        if ($userRole != 'super admin') {

            // 1. Determine the associated Company Owner ID (parent_id for sub-users, own ID for owner)
            $companyOwnerId = ($userRole == 'owner') ? $user->id : $user->parent_id;

            // Apply comprehensive filtering for all non-super admin users
            $notices->where(function ($query) use ($companyOwnerId, $userRole, $targetRoleForQuery, $user) {

                // RULE A: Creator Visibility (User must see notes they created)
                $query->where('parent_id', $user->id);

                // RULE B: Global Notices (owner_id is NULL, created by Super Admin)
                // Visible if they target this user's role. We use $targetRoleForQuery for 'maintainer' -> 'artisan'
                $query->orWhere(function ($q) use ($targetRoleForQuery) {
                    $q->whereNull('owner_id')
                      ->whereJsonContains('target_roles', $targetRoleForQuery);
                });

                // RULE C: Company Notices (Created by Owner/Manager)
                // Visible if linked to the user's company (owner_id) AND they target this user's role.
                if ($companyOwnerId) {
                    $query->orWhere(function ($q) use ($companyOwnerId, $targetRoleForQuery) {
                        $q->where('owner_id', $companyOwnerId)
                          ->whereJsonContains('target_roles', $targetRoleForQuery);
                    });
                }
            });
        }

        $notes = $notices->orderBy('created_at', 'desc')->get();
        return view('note.index', compact('notes'));
    }


    public function create()
    {
        if (!\Auth::user()->can('create note')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        // Available roles for the owner/manager to target.
        // The key is the role stored in the 'target_roles' DB column.
        $target_roles = [
            'owner' => 'Owner',
            'manager' => 'Manager',
            'tenant' => 'Tenant',
            'artisan' => 'Artisan', // Changed from 'maintainer' to 'artisan' for consistency with DB data
        ];

        $user_type = \Auth::user()->type;

        return view('note.create', compact('user_type', 'target_roles'));
    }


    /**
     * Handles saving the new notice with the correct ownership and roles.
     */
    public function store(Request $request)
    {
        if (\Auth::user()->can('create note')) {

            $user = Auth::user();

            $validator = \Validator::make(
                $request->all(), [
                    'title' => 'required',
                    'description' => 'required',
                    'attachment' => 'nullable|file',
                    'target_roles' => 'nullable|array',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            // Attachment Handling (standard file upload logic)
            $noteFileName = '';
            if (!empty($request->attachment)) {
                $noteFilenameWithExt = $request->file('attachment')->getClientOriginalName();
                $noteFilename = pathinfo($noteFilenameWithExt, PATHINFO_FILENAME);
                $noteExtension = $request->file('attachment')->getClientOriginalExtension();
                $noteFileName = $noteFilename . '_' . time() . '.' . $noteExtension;
                $directory = storage_path('upload/applicant/attachment');
                if (!file_exists($directory)) {
                    mkdir($directory, 0777, true);
                }
                $request->file('attachment')->storeAs('upload/applicant/attachment/', $noteFileName);
            }

            $note = new NoticeBoard();
            $note->title = $request->title;
            $note->description = $request->description;
            $note->attachment = $noteFileName;
            $note->parent_id = $user->id; // The creator's ID

            $targetRoles = $request->input('target_roles', []);

            // --- HIERARCHY LOGIC: Set owner_id and target_roles ---
            if ($user->type == 'super admin') {
                $note->owner_id = null;
                $note->target_roles = ['owner'];
            }
            else if ($user->type == 'owner') {
                $note->owner_id = $user->id;
                $note->target_roles = $targetRoles;
            }
            else {
                // For sub-users (Manager, Artisan, etc.)
                $ownerId = $user->parent_id;
                if (!$ownerId) {
                    return redirect()->back()->with('error', __('This user must be linked to an Owner to post.'));
                }
                $note->owner_id = $ownerId;

                // Ensure the Owner is ALWAYS included in the target list for sub-user posts
                if (!in_array('owner', $targetRoles)) {
                    $targetRoles[] = 'owner';
                }

                // Sanitize and assign the final roles
                $finalRoles = array_diff($targetRoles, ['super admin']);
                $note->target_roles = array_values($finalRoles);
            }

            $note->save();

            return redirect()->back()->with('success', __('Note successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function show(NoticeBoard $noticeBoard)
    {
        // Not used
    }


    public function edit($id)
    {
        if (\Auth::user()->can('edit note')) {
            $note = NoticeBoard::find($id);
            $user = Auth::user();

            // --- PERMISSION CHECK: ONLY CREATOR OR SUPER ADMIN CAN EDIT ---
            if ($user->type != 'super admin' && $note->parent_id != $user->id) {
                return redirect()->back()->with('error', __('You can only edit notes you have created.'));
            }

            $noteTargetRoles = is_array($note->target_roles) ? $note->target_roles : [];

            // If a non-Owner/SA created the note, the 'owner' role was forced in the DB.
            // We remove it for display so the user doesn't try to uncheck it.
            if ($user->type != 'owner' && $user->type != 'super admin' && in_array('owner', $noteTargetRoles)) {
                 // Clone the array for the view, excluding 'owner' if it was mandatory
                 $note->target_roles_array = array_diff($noteTargetRoles, ['owner']);
            } else {
                 $note->target_roles_array = $noteTargetRoles;
            }

            return view('note.edit', compact('note'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit note')) {
            $validator = \Validator::make(
                $request->all(), [
                    'title' => 'required',
                    'description' => 'required',
                    'target_roles' => 'nullable|array',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $user = Auth::user();
            $note = NoticeBoard::find($id);

            // --- PERMISSION CHECK: ONLY CREATOR OR SUPER ADMIN CAN UPDATE ---
            if ($user->type != 'super admin' && $note->parent_id != $user->id) {
                return redirect()->back()->with('error', __('You can only update notes you have created.'));
            }

            $note->title = $request->title;
            $note->description = $request->description;
            $targetRoles = $request->input('target_roles', []);

            // Handle target role updates based on the creator's type
            if (is_null($note->owner_id)) {
                // Super Admin post: Target must remain fixed to ['owner'].
                $note->target_roles = ['owner'];
            }
            elseif ($note->owner_id) {
                if ($user->type != 'owner') {
                    // Sub-user (Manager, Artisan) update: Owner must remain mandatory
                    if (!in_array('owner', $targetRoles)) {
                        $targetRoles[] = 'owner';
                    }
                    $finalRoles = array_diff($targetRoles, ['super admin']);
                    $note->target_roles = array_values($finalRoles);
                }
                else {
                    // Owner update: use the selected roles directly
                    $note->target_roles = $targetRoles;
                }
            }

            // Attachment logic (omitted for brevity, assuming standard update logic)
            if (!empty($request->attachment)) {
                 $noteFilenameWithExt = $request->file('attachment')->getClientOriginalName();
                 $noteFilename = pathinfo($noteFilenameWithExt, PATHINFO_FILENAME);
                 $noteExtension = $request->file('attachment')->getClientOriginalExtension();
                 $noteFileName = $noteFilename . '_' . time() . '.' . $noteExtension;
                 $directory = storage_path('upload/applicant/attachment');

                 if (!empty($note->attachment) && file_exists($directory . '/' . $note->attachment)) {
                     unlink($directory . '/' . $note->attachment);
                 }
                 if (!file_exists($directory)) {
                     mkdir($directory, 0777, true);
                 }
                 $request->file('attachment')->storeAs('upload/applicant/attachment/', $noteFileName);
                 $note->attachment = $noteFileName;
            }

            $note->save();

            return redirect()->back()->with('success', __('Note successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('delete note')) {
            $note = NoticeBoard::find($id);
            $user = Auth::user();

            // --- PERMISSION CHECK: ONLY CREATOR OR SUPER ADMIN CAN DELETE ---
            if ($user->type != 'super admin' && $note->parent_id != $user->id) {
                return redirect()->back()->with('error', __('You can only delete notes you have created.'));
            }

            $dir = storage_path('upload/applicant/attachment');
            if ($note->attachment) {
                if (file_exists($dir . '/' . $note->attachment)) {
                    unlink($dir . '/' . $note->attachment);
                }
            }

            $note->delete();

            return redirect()->back()->with('success', 'Note successfully deleted.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}