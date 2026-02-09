
   @include('header') 
    <div class="contatiner">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow p4">
                    
                </div>
            </div>
        </div>
        
        <div class="table-contatiners">
            <div class="row">
            <div class="col-md-6">
                @php
                 $role=Auth::check() ? Auth::user()->role : '';
                @endphp
                @if($role=='SuperAdmin')
                <p>Clients</p>
                @elseif($role=='Admin')
                <p>Team Members</p>
                @else
                <p>Generated Short Urls</p>
                @endif
            </div>
            <div class="col-md-6">
                @if($role=='SuperAdmin')
                <a href="{{route('super-invite')}}">Invite</a>
                @elseif($role=='Admin')
                <a href="{{route('admin-invite')}}">Invite</a>
                @else
                <a href="{{route('shorturl-design')}}">Generate</a>
                @endif
            </div>
        </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="data_table">

                    <thead class="thead-light">
                        @if($role=='SuperAdmin')
                         <tr>
                            <th>Sr no.</th>
                            <th>Client Name</th>
                            <th>Users</th>
                            <th>Total Generated Urls</th>
                            <th>Total Url Hits</th>
                         </tr>
                        @elseif($role=='Admin')
                          <tr>
                            <th>Sr no.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Total </th>
                            <th>Total hits</th>
                          </tr>
                        @else
                            <tr>
                                <th>Sr no.</th>
                                <th>Short Url</th>
                                <th>Long Url</th>
                                <th>Hits</th>
                                <th>Created on</th>
                            </tr>
                        @endif
                        
                    </thead>
                    <tbody>
                    @if($role=='SuperAdmin')
                        @if(isset($data) && $data->count() > 0)
                            @foreach($data as $index => $user)
                                @php
                                    $total=$user->count();
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name ?? '' }}</td>
                                    <td>{{ $user->total_users }}</td>
                                    <td>{{ $user->urls_count }}</td>
                                    <td>{{ $user->hits_count }}</td>
                                </tr>
                            @endforeach
                        @endif
                    @elseif($role=='Admin')
                         @if(isset($data) && $data->count() > 0)
                            @foreach($data as $index => $user)             
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name ?? '' }}</td>
                                    <td>{{ $user->email ?? '' }}</td>
                                    <td>{{ $user->role ?? ''}}</td>
                                    <td>{{ $user->short_urls_count }}</td>
                                    <td>{{ $user->short_urls_sum_clicks ?? 0 }}</td>
                                </tr>
                            @endforeach
                        @endif
                    @else
                        @if(isset($data) && $data->count() > 0)
                            @foreach($data as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                       <a href="{{ url($user->short_url) }}" target="_blank">
                                     {{ url($user->short_url) }}
                                      </a>
                                    </td>
                                    <td>{{ $user->long_url ?? '' }}</td>
                                    <td>{{ $user->clicks ?? 0 }}</td>
                                    <td>{{ $user->created_at ?? '' }}</td>
                                </tr>
                            @endforeach
                        @endif    
                    @endif
                    </tbody>
                </table>
            </div> 
            @if($role==='Admin')
            <div class="row">
                <div class="col-md-6">
                    <p>Generated Short Url</p>
                </div>
                <div class="col-md-6">
                     <a href="{{route('shorturl-design')}}">Generate</a>
                </div>
            </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="data_table">
                    @if($role==='SuperAdmin' || $role==='Admin')
                        <thead class="thead-light">
                         <tr>
                                <th>Sr no.</th>
                                <th>Short Url</th>
                                <th>Long Url</th>
                                <th>Hits</th>
                                <th>Users</th>
                                <th>Created on</th>
                            </tr>
                        </thead>
                        <tbody>
                        @if(isset($urlData) && $urlData->count() > 0)
                            @foreach($urlData as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                       <a href="{{ url($user->short_url) }}" target="_blank">
                                     {{ url($user->short_url) }}
                                      </a>
                                    </td>
                                    <td>{{ $user->long_url ?? '' }}</td>
                                    <td>{{ $user->clicks ?? 0 }}</td>
                                    <td>{{$user->user->name ?? ''}}</td>
                                    <td>{{ $user->created_at ?? '' }}</td>
                                </tr>
                            @endforeach
                        @endif    
                        </tbody>
                    @else
                    @endif
                </table>
            </div>
        </div> 
    </div>
    @include('footer')
    
