@extends('backend.layouts.master')

@section('main-content')
<div class="container-fluid">
  
  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Message Detail</h1>
    <a href="{{ route('admin.message', $message->breadcrum_id ?? 4) }}" class="btn btn-secondary btn-sm shadow-sm">
      <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i> Back to Messages
    </a>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3 bg-light d-flex flex-row align-items-center justify-content-between border-bottom-0">
      <h6 class="m-0 font-weight-bold text-primary">Subject: {{ $message->subject }}</h6>
      <span class="badge badge-info shadow-sm py-2 px-3">
        <i class="fas fa-calendar-alt mr-1"></i> {{ $message->created_at->format('F d, Y h:i A') }}
      </span>
    </div>
    
    <div class="card-body">
      @if($message)
        <!-- Sender Information Header -->
        <div class="row border-bottom pb-4 mb-4 align-items-center">
          <div class="col-auto">
            @if($message->photo)
              <img src="{{ $message->photo }}" class="img-profile rounded-circle img-thumbnail shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
            @else 
              <img src="{{ asset('backend/img/avatar.png') }}" class="img-profile rounded-circle img-thumbnail shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
            @endif
          </div>
          <div class="col">
            <h4 class="text-gray-900 font-weight-bold mb-1">{{ $message->name }}</h4>
            <div class="row mt-2">
              <div class="col-md-auto col-12 mr-3 mb-2 mb-md-0">
                <a href="mailto:{{ $message->email }}" class="text-decoration-none text-muted">
                  <i class="fas fa-envelope text-primary mr-2"></i> {{ $message->email }}
                </a>
              </div>
              <div class="col-md-auto col-12 mr-3 mb-2 mb-md-0">
                <a href="tel:{{ $message->phone }}" class="text-decoration-none text-muted">
                  <i class="fas fa-phone text-primary mr-2"></i> {{ $message->phone }}
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Message Body Section -->
        <div class="row mb-4">
          <div class="col-12">
            <h5 class="font-weight-bold text-gray-800 mb-3">Message Content:</h5>
            <div class="p-4 bg-light rounded text-gray-900 shadow-sm" style="line-height: 1.7; font-size: 1.05rem; white-space: pre-line; border-left: 4px solid #4e73df;">
              {{ $message->message }}
            </div>
          </div>
        </div>

        <!-- Attachment (Prescription/File) Section -->
        @if($message->prescription)
          @php
            $isPublicFile = file_exists(public_path('images/prescription/'.$message->id.'/'.$message->prescription));
            $filePath = $isPublicFile ? asset('images/prescription/'.$message->id.'/'.$message->prescription) : asset('storage/prescription/'.$message->id.'/'.$message->prescription);
            $fileExtension = strtolower(pathinfo($message->prescription, PATHINFO_EXTENSION));
          @endphp
          
          <div class="row">
            <div class="col-12">
              <hr class="my-4">
              <h5 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-paperclip mr-2 text-primary"></i> Attachment:</h5>
              
              @if(isset($isPublicFile))
                <div class="card shadow-sm border mb-3" style="max-width: 650px;">
                  <div class="card-header py-2 bg-light font-weight-bold text-gray-700">
                    File Preview ({{ strtoupper($fileExtension) }})
                  </div>
                  <div class="card-body bg-gray-100 p-2 text-center">
                    @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp']))
                      <img src="{{ $filePath }}" class="img-fluid rounded shadow-sm" style="max-height: 450px; display: inline-block;" alt="Attachment Preview">
                    @elseif($fileExtension === 'pdf')
                      <div style="height: 550px;">
                        <embed src="{{ $filePath }}" type="application/pdf" width="100%" height="100%" />
                      </div>
                    @else
                      <div class="py-5 text-center text-muted">
                        <i class="fas fa-file-alt fa-3x mb-3 text-secondary"></i>
                        <p class="mb-1 font-weight-bold text-gray-800">Preview not available for .{{ $fileExtension }} files</p>
                        <p class="small mb-0">Please click the button below to download and view the file.</p>
                      </div>
                    @endif
                  </div>
                </div>
              @endif
              
              <div>
                <a href="{{ $filePath }}" download class="btn btn-primary btn-icon-split shadow-sm">
                  <span class="icon text-white-50">
                    <i class="fas fa-download"></i>
                  </span>
                  <span class="text">Download Prescription File</span>
                </a>
              </div>
            </div>
          </div>
        @endif

      @else
        <div class="alert alert-danger text-center">
          No message data found.
        </div>
      @endif
    </div>
  </div>

</div>
@endsection