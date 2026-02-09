  @include('header') 
  <div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-12">
            <h5>Invite New Team Member</h5>
            <div class="card shadow p-4">
                {{-- Error message --}}
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('admin-register') }}">
                    @csrf
                    <!-- Email -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    >
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                           <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email"
                                    class="form-control"
                                    value="{{ old('email') }}"
                                    >
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                           <div class="mb-3">
                                <label>Role</label>
                                <br>
                                <select name="role" id="">
                                    <option value="Admin">Admin</option>
                                    <option value="Member">Member</option>
                                </select>
                                @error('role')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                              <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password"
                                    class="form-control"
                                    >
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                     </div>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-primary " type="submit" style="margin-top: 10px;">
                              Send Invitation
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