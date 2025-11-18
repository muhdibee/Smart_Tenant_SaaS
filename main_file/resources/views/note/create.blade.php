{{Form::open(['url'=>'note','method'=>'post', 'enctype' => "multipart/form-data"])}}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{Form::label('title',__('Title'),array('class'=>'form-label'))}}
            {{Form::text('title',null,array('class'=>'form-control','placeholder'=>__('Enter note title')))}}
        </div>
        <div class="form-group col-md-12">
            {{Form::label('attachment',__('Attachment'),array('class'=>'form-label'))}}
            {{Form::file('attachment',array('class'=>'form-control'))}}
        </div>
        
        {{-- Checkbox/Targeting Section --}}
        @php
            // These are the roles an Owner/Manager can target.
            // Note: 'owner' is automatically added for Manager posts in the controller.
            $roles = [
                'tenant' => 'Tenants', 
                'manager' => 'Managers', 
                'artisan' => 'Artisans',
                'owner' => 'Owners', // Owners can target other Owners in the SaaS (optional, based on requirement)
            ];
            
            // Assume $user_type is passed from the controller (See Step 2)
            $user_type = \Auth::user()->type;
        @endphp

        {{-- Display role selector only for Owner and Manager --}}
        @if ($user_type == 'owner' || $user_type == 'manager')
            <div class="form-group col-md-12 mt-2">
                {{ Form::label('target_roles', __('Target Roles'), ['class' => 'form-label']) }}
                <div class="d-flex flex-wrap">
                    @foreach ($roles as $roleKey => $roleLabel)
                        {{-- Owner users can select any role. Manager users CANNOT select the Super Admin role. --}}
                        @if ($roleKey != 'super admin')
                            <div class="form-check me-3 mb-2">
                                {{ Form::checkbox('target_roles[]', $roleKey, false, ['class' => 'form-check-input', 'id' => 'role-' . $roleKey]) }}
                                {{ Form::label('role-' . $roleKey, __($roleLabel), ['class' => 'form-check-label']) }}
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
        
        <div class="form-group col-md-12">
            {{Form::label('description',__('Description'),array('class'=>'form-label'))}}
            {{Form::textarea('description',null,array('class'=>'form-control','rows'=>5))}}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{Form::submit(__('Create'),array('class'=>'btn btn-primary btn-rounded'))}}
</div>
{{ Form::close() }}