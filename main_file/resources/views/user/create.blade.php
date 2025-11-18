{{Form::open(array('url'=>'users','method'=>'post'))}}
<div class="modal-body">
    <div class="row">
        @if(\Auth::user()->type != 'super admin')
            {{-- Filtered Role Selection for Managers/Staff --}}
            <div class="form-group col-md-6">
                {{ Form::label('role', __('Assign Role'),['class'=>'form-label']) }}
                {{-- 
                    NOTE: The $userRoles variable coming from UserController::create() 
                    must be filtered in the controller to exclude 'artisan' and 'tenant' roles, 
                    leaving only roles like 'manager' or 'staff'. 
                --}}
                {!! Form::select('role', $userRoles, null,array('class' => 'form-control hidesearch','required'=>'required')) !!}
            </div>
        @endif
        
        @if(\Auth::user()->type == 'super admin')
            {{-- Super Admin creates Owners --}}
            <div class="form-group col-md-6">
                {{Form::label('name',__('Owner Name'),array('class'=>'form-label')) }}
                {{Form::text('name',null,array('class'=>'form-control','placeholder'=>__('Enter Owner Name'),'required'=>'required'))}}
            </div>
        @else
            {{-- Owner/Manager creates Staff/Managers --}}
            <div class="form-group col-md-6">
                {{Form::label('first_name',__('First Name'),array('class'=>'form-label')) }}
                {{Form::text('first_name',null,array('class'=>'form-control','placeholder'=>__('Enter First Name'),'required'=>'required'))}}
            </div>
            <div class="form-group col-md-6">
                {{Form::label('last_name',__('Last Name'),array('class'=>'form-label')) }}
                {{Form::text('last_name',null,array('class'=>'form-control','placeholder'=>__('Enter Last Name'),'required'=>'required'))}}
            </div>
        @endif
        
        <div class="form-group col-md-6">
            {{Form::label('email',__('Staff Email'),array('class'=>'form-label'))}}
            {{Form::text('email',null,array('class'=>'form-control','placeholder'=>__('Enter staff email'),'required'=>'required'))}}
        </div>
        <div class="form-group col-md-6">
            {{Form::label('password',__('Staff Password'),array('class'=>'form-label'))}}
            {{Form::password('password',array('class'=>'form-control','placeholder'=>__('Enter staff password'),'required'=>'required','minlength'=>"6"))}}
        </div>
        <div class="form-group col-md-6">
            {{Form::label('phone_number',__('Staff Phone Number'),array('class'=>'form-label')) }}
            {{Form::text('phone_number',null,array('class'=>'form-control','placeholder'=>__('Enter staff phone number')))}}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{Form::submit(__('Create'),array('class'=>'btn btn-primary ml-10'))}}
</div>
{{Form::close()}}