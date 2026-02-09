  @include('header') 
  <div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-12">
            <h5>Generate Short Url</h5>
            <div class="card shadow p-4">
                {{-- Error message --}}
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('shorturl-create') }}">
                    @csrf
                    <!-- Email -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label>Long Url</label>
                                <input type="text" name="long_url"
                                    class="form-control"
                                    value="{{ old('long_url') }}"
                                    >
                                @error('long_url')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        
                     </div>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-primary " type="submit" style="margin-top: 10px;">
                              Genereate
                            </button>
                        </div>
                    </div>
                    <!-- Password -->
                    
                    <!-- Button -->
                    
                </form>
            </div>
        </div>
    </div>
</div>
  @include('footer')