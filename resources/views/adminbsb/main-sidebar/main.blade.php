<section>
    @if(!Auth::user())
        {{ route('login') }}
        
    @endif
    <!-- Left Sidebar -->
    <aside id="leftsidebar" class="sidebar">
        <!-- User Info -->
        <div class="user-info">
            @if (auth()->check())
                <div class="image">
                    <img src="{{ asset('adminbsb/images/user.png') }}" width="48" height="48" alt="User" />
                </div>
            @endif
            <div class="info-container">
                @if (auth()->check())
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ Auth::user()->name }}</div>
                    @if(Auth::user()->hasRole('freelance'))
                        @if(Auth::user()->is_verified == 1)
                            <div class="email"> <i class="material-icons" style="color:blue">verified_user</i>  <b>Verified</b> </div>
                        @else
                            <div class="email"> <i class="material-icons" style="color:black">unpublished</i>  <b>Not Verified</b> </div>
                        @endif
                    @else
                        <div class="email">{{ Auth::user()->email }}</div>
                    @endif
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            {{-- <li><a href="javascript:void(0);"><i class="material-icons">person</i>Profile</a></li> --}}
                            {{-- <li role="seperator" class="divider"></li> --}}
                            <form id="logout-form" action="{{ url('logout') }}" method="POST" style="display: none;">
                              {{ csrf_field() }}
                            </form>
                            {{-- <li>
                              <a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i> <span>Logout</span></a>
                            </li> --}}
                            <li><a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="material-icons">input</i>Sign Out</a></li>
                            {{-- <li><a href="javascript:void(0);"><i class="material-icons">group</i>Followers</a></li>
                            <li><a href="javascript:void(0);"><i class="material-icons">shopping_cart</i>Sales</a></li>
                            <li><a href="javascript:void(0);"><i class="material-icons">favorite</i>Likes</a></li>
                            <li role="seperator" class="divider"></li> --}}
                        </ul>
                    </div>
                @else
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="{{ route('login') }}"><i class="material-icons">input</i>Sign In</a></li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
        <!-- #User Info -->
        <!-- Menu -->
        <div class="menu">
            <ul class="list">
                <li class="header">MAIN NAVIGATION</li>
                <li class="active">
                    <a href="{{ url('/home') }}">
                        <i class="material-icons">home</i>
                        <span>Home</span>
                    </a>
                </li>
                   
                @if(Auth::user()->hasRole('KU'))
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">description</i>
                            <span>IR</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="{{ route('ku_verifikasi.index') }}">Daftar IR Jamaah</a>
                            </li>

                            <li>
                                <a href="{{ route('ku.create_ir_manual') }}">Tambahkan IR Baru (MANUAL)</a>
                            </li>
                            
                            <li>
                                <a href="{{ route('ku.create_data_bulanan') }}">Download Laporan Bulanan</a>
                            </li>
                        </ul>
                    </li>    
                @elseif(Auth::user()->hasRole('SA'))
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">description</i>
                            <span>IR</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="{{ route('sa.akun.index') }}">Daftar Akun Jamaah</a>
                            </li>
                        
                            <li>
                                <a href="{{ route('ku_verifikasi.index') }}">Daftar IR Jamaah</a>
                            </li>

                            <li>
                                <a href="{{ route('ku.create_ir_manual') }}">Tambahkan IR Baru (MANUAL)</a>
                            </li>
                            
                            <li>
                                <a href="{{ route('ku.create_data_bulanan') }}">Download Laporan Bulanan</a>
                            </li>
                        </ul>
                    </li>
                @else
                    <li>
                        <a href="{{ route('user.edit',Auth::id()) }}">
                            <i class="material-icons">account_box</i>
                            <span>Ubah Data Akun</span>
                        </a>
                    </li>
                    <li>
                        
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">description</i>
                            <span>IR</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="{{ route('infaq_rutin.index') }}">Daftar IR Saya</a>
                            </li>

                            <li>
                                <a href="{{ route('infaq_rutin.create') }}">Tambahkan IR Baru</a>
                            </li>
                        </ul>
                    </li>
                @endif
                

            </ul>
        </div>
        <!-- #Menu -->
        <!-- Footer -->
        <!-- <div class="legal">
            <div class="copyright">
                &copy; 2016 - 2017 <a href="javascript:void(0);">AdminBSB - Material Design</a>.
            </div>
            <div class="version">
                <b>Version: </b> 1.0.5
            </div>
        </div> -->
        <!-- #Footer -->
    </aside>
    <!-- #END# Left Sidebar -->
    <!-- Right Sidebar -->
    {{-- <aside id="rightsidebar" class="right-sidebar">
        <ul class="nav nav-tabs tab-nav-right" role="tablist">
            <li role="presentation" class="active"><a href="#skins" data-toggle="tab">SKINS</a></li>
            <li role="presentation"><a href="#settings" data-toggle="tab">SETTINGS</a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane fade in active in active" id="skins">
                <ul class="demo-choose-skin">
                    <li data-theme="red" class="active">
                        <div class="red"></div>
                        <span>Red</span>
                    </li>
                    <li data-theme="pink">
                        <div class="pink"></div>
                        <span>Pink</span>
                    </li>
                    <li data-theme="purple">
                        <div class="purple"></div>
                        <span>Purple</span>
                    </li>
                    <li data-theme="deep-purple">
                        <div class="deep-purple"></div>
                        <span>Deep Purple</span>
                    </li>
                    <li data-theme="indigo">
                        <div class="indigo"></div>
                        <span>Indigo</span>
                    </li>
                    <li data-theme="blue">
                        <div class="blue"></div>
                        <span>Blue</span>
                    </li>
                    <li data-theme="light-blue">
                        <div class="light-blue"></div>
                        <span>Light Blue</span>
                    </li>
                    <li data-theme="cyan">
                        <div class="cyan"></div>
                        <span>Cyan</span>
                    </li>
                    <li data-theme="teal">
                        <div class="teal"></div>
                        <span>Teal</span>
                    </li>
                    <li data-theme="green">
                        <div class="green"></div>
                        <span>Green</span>
                    </li>
                    <li data-theme="light-green">
                        <div class="light-green"></div>
                        <span>Light Green</span>
                    </li>
                    <li data-theme="lime">
                        <div class="lime"></div>
                        <span>Lime</span>
                    </li>
                    <li data-theme="yellow">
                        <div class="yellow"></div>
                        <span>Yellow</span>
                    </li>
                    <li data-theme="amber">
                        <div class="amber"></div>
                        <span>Amber</span>
                    </li>
                    <li data-theme="orange">
                        <div class="orange"></div>
                        <span>Orange</span>
                    </li>
                    <li data-theme="deep-orange">
                        <div class="deep-orange"></div>
                        <span>Deep Orange</span>
                    </li>
                    <li data-theme="brown">
                        <div class="brown"></div>
                        <span>Brown</span>
                    </li>
                    <li data-theme="grey">
                        <div class="grey"></div>
                        <span>Grey</span>
                    </li>
                    <li data-theme="blue-grey">
                        <div class="blue-grey"></div>
                        <span>Blue Grey</span>
                    </li>
                    <li data-theme="black">
                        <div class="black"></div>
                        <span>Black</span>
                    </li>
                </ul>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="settings">
                <div class="demo-settings">
                    <p>GENERAL SETTINGS</p>
                    <ul class="setting-list">
                        <li>
                            <span>Report Panel Usage</span>
                            <div class="switch">
                                <label><input type="checkbox" checked><span class="lever"></span></label>
                            </div>
                        </li>
                        <li>
                            <span>Email Redirect</span>
                            <div class="switch">
                                <label><input type="checkbox"><span class="lever"></span></label>
                            </div>
                        </li>
                    </ul>
                    <p>SYSTEM SETTINGS</p>
                    <ul class="setting-list">
                        <li>
                            <span>Notifications</span>
                            <div class="switch">
                                <label><input type="checkbox" checked><span class="lever"></span></label>
                            </div>
                        </li>
                        <li>
                            <span>Auto Updates</span>
                            <div class="switch">
                                <label><input type="checkbox" checked><span class="lever"></span></label>
                            </div>
                        </li>
                    </ul>
                    <p>ACCOUNT SETTINGS</p>
                    <ul class="setting-list">
                        <li>
                            <span>Offline</span>
                            <div class="switch">
                                <label><input type="checkbox"><span class="lever"></span></label>
                            </div>
                        </li>
                        <li>
                            <span>Location Permission</span>
                            <div class="switch">
                                <label><input type="checkbox" checked><span class="lever"></span></label>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </aside> --}}
    <!-- #END# Right Sidebar -->
</section>