@extends('admin.layouts.app')
@section('panel')
<!-- Content -->
<div class="row">
  <!-- FormValidation -->
  <div class="col-12">
    <div class="card">
      <h5 class="card-header">Edit Customer</h5>
      <div class="card-body">
        <form id="editCustomerForm" method="POST" action="{{ route('updateCustomer',$customer['id']) }}" class="row g-3" enctype="multipart/form-data">
          @csrf
          <div class="col-md-6">
            <label class="form-label" for="formValidationName">Full Name</label><label class="text-danger">*</label>
            <input type="text" id="formValidationName" class="form-control" placeholder="John Doe" name="name" value="{{$customer['name']}}" />
            @if ($errors->has('name'))
              <span class="text-danger">{{ $errors->first('name') }}</span>
            @endif
          </div>
          <div class="col-md-6">
            <label class="form-label" for="formValidationEmail">Email</label><label class="text-danger">*</label>
            <input class="form-control" type="email" id="formValidationEmail" name="email" placeholder="john.doe" value="{{$customer['email']}}"/>
            @if ($errors->has('email'))
              <span class="text-danger">{{ $errors->first('email') }}</span>
            @endif
          </div>
          <div class="col-md-6">
            <div class="form-password-toggle">
              <label class="form-label" for="formValidationPass">Password</label>
              <input class="form-control" type="password" id="formValidationPass" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="multicol-password2" />
              @if ($errors->has('password'))
                <span class="text-danger">{{ $errors->first('password') }}</span>
              @endif
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-password-toggle">
              <label class="form-label" for="formValidationConfirmPass">Confirm Password</label>
              <input class="form-control" type="password" id="formValidationConfirmPass" name="cpassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="multicol-confirm-password2" />
              @if ($errors->has('cpassword'))
                <span class="text-danger">{{ $errors->first('cpassword') }}</span>
              @endif
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="formValidationMobile">Mobile Number</label><label class="text-danger">*</label>
            <input type="Number" id="formValidationMobile" class="form-control" placeholder="8888888888" name="mobile" value="{{$customer['mobile']}}"/>
            @if ($errors->has('mobile'))
              <span class="text-danger">{{ $errors->first('mobile') }}</span>
            @endif
          </div>

          <div class="col-md-6">
            <label for="formValidationFile" class="form-label">GST Number</label>
            <input class="form-control" type="text" id="formValidationFile" name="gst_number" value="{{$customer['gst_number']}}">
          </div>

          <div class="col-md-6">
            <label for="formValidationFile" class="form-label">Profile Pic</label>
            <?php if($customer['image_url']!=''){?>
              <img src="{{ asset($customer['image_url'])}}" alt="<?=$customer['name'];?>" style="height: 100px; width: 100%;">
            <?php } ?>
            <input class="form-control" type="file" id="formValidationFile" name="profile">
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <div class="form-check custom mb-2">
              <input type="radio" id="formValidationGender" value="male" name="gender" class="form-check-input" <?=($customer['gender']=='male')?'checked':''?>  />
              <label class="form-check-label" for="formValidationGender">Male</label>
            </div>
            <div class="form-check custom">
              <input type="radio" id="formValidationGender2" value="female" name="gender" class="form-check-input" <?=($customer['gender']=='female')?'checked':''?>/>
              <label class="form-check-label" for="formValidationGender2">Female</label>
            </div>
          </div>

          <div class="col-md-12">
            <label class="form-label" for="formValidationBio">Address</label>
            <textarea class="form-control" id="formValidationBio" name="address" rows="3">{{$customer['address']}}</textarea>
          </div>

          <div class="col-12">
            <button type="submit" name="submitButton" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- /FormValidation -->
</div>
<!-- / Content -->
@endsection