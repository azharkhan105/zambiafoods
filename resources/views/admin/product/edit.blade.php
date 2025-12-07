@extends('admin.layouts.app')
@section('panel')
<!-- Content -->
<div class="row">
  <!-- FormValidation -->
  <div class="col-12">
    <div class="card">
      <h5 class="card-header">Edit Product</h5>
      <div class="card-body">
        <form id="addProductForm" method="POST" action="{{route('updateProduct',$product[0]['id'])}}" class="row g-3" enctype="multipart/form-data">
          @csrf
          @if(count($packings)>0)
          <div class="col-md-6">
            <label class="form-label">Packing</label><label class="text-danger">*</label><br/>
            {{-- @foreach($packings as $key => $p)
            <input class="form-check-input" name="packing_id" type="radio" value="{{$p['id']}}" id="inlineRadio{{$key}}" <?=in_array($p['id'], $packing_id)?'checked':'';?> />
            <label class="form-check-label" for="inlineRadio{{$key}}">{{ $p['size'] }}</label>
            @endforeach --}}
            <select class="form-control" name="packing_id" id="packing_id">
              <option value="">Select Packing</option>
              @foreach($packings as $key => $p)
                <option value="{{$p['id']}}" @if(in_array($p['id'], $packing_id)) selected @endif>{{ $p['size'] }}</option>
              @endforeach
            </select>
          </div>
          @endif
          <div class="col-md-6">
            <label class="form-label">Name</label><label class="text-danger">*</label>
            <input type="text" id="formValidationName" class="form-control" name="name" value="{{$product[0]['name']}}" />
            @if ($errors->has('name'))
              <span class="text-danger">{{ $errors->first('name') }}</span>
            @endif
          </div>
          <div class="col-md-6">
            <label class="form-label">Price</label><label class="text-danger">*</label>
            <input class="form-control" type="text" id="formValidationAmount" name="amount" value="{{$product[0]['amount']}}"/>
            @if ($errors->has('amount'))
              <span class="text-danger">{{ $errors->first('amount') }}</span>
            @endif
          </div>
          <div class="col-md-6">
            <label for="formValidationFile" class="form-label">Image Upload</label>
            <?php if($product[0]['image_url']!=''){?>
              <img src="{{ asset($product[0]['image_url'])}}" alt="<?=$product[0]['name'];?>" style="height: 100px; width: 100%;">
            <?php } ?>
            <input class="form-control" type="file" id="formValidationFile" name="productImage">
          </div>
          <div class="col-md-6">
          @php $status = old('status') ? old('status') : $product[0]['status']; @endphp
          <label class="form-label" for="formValidationStatus">Status</label><label class="text-danger">*</label>
          <select id="formValidationStatus" name="status" class="form-select">
            <option value="1" @if($status == 1) selected @endif>Active</option>
            <option value="0" @if($status == 0) selected @endif>Inactive</option>
          </select>
          @if ($errors->has('status'))
          <span class="text-danger">{{ $errors->first('status') }}</span>
          @endif
        </div>
          <div class="col-md-6">
            <label class="form-label" for="formValidationBio">Description</label>
            <textarea class="form-control" id="formValidationBio" name="description" rows="3">{{$product[0]['description']}}</textarea>
          </div>
          <div class="col-12">
            <button type="submit" name="submitButton" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- /FormValidation -->
</div>
<!-- / Content -->
@endsection