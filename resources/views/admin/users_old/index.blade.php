
 @extends('admin.layouts.app')
 @section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="text-blue m-0">Admin User</h3>
                        <a href="#" class="btn dark-btn mt-0 small-btn">Add User</a>
                    </div>

                    <div class="admin-wrapper">
                        <div class="admin-table">
                            <div class=" mb-4">
                                <div class="table-responsive">
                                    <table class="table" id="dataTable3" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Full Name</th>
                                                <th scope="col">User Name</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Registration&nbsp;Date</th>
                                                <th scope="col">Membership</th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Minnie Terry</div></td>
                                                <td>minnie.terry</td>
                                                <td>minnieterry@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Support Agents, Registered User</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Joyce Baker</div></td>
                                                <td>joyce.baker</td>
                                                <td>joycebaker@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Marketing, Registered Users</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Kathryn Cunni</div></td>
                                                <td>kathryn.cunni</td>
                                                <td>kathryn.cunni@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Marketing, Registered Users</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Gina Rose</div></td>
                                                <td>gina.rose</td>
                                                <td>ginarose@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Marketing, Registered Users</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Ronnie Mills</div></td>
                                                <td>ronnie.mills</td>
                                                <td>ronniemills@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Support Agents, Registered User</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Minnie Terry</div></td>
                                                <td>minnie.terry</td>
                                                <td>minnieterry@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Support Agents, Registered User</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Joyce Baker</div></td>
                                                <td>joyce.baker</td>
                                                <td>joycebaker@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Marketing, Registered Users</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Kathryn Cunni</div></td>
                                                <td>kathryn.cunni</td>
                                                <td>kathryn.cunni@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Marketing, Registered Users</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Gina Rose</div></td>
                                                <td>gina.rose</td>
                                                <td>ginarose@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Marketing, Registered Users</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><input type="checkbox" value=""></td>
                                                <td><div class="user-name"><img src="{{ asset('web_assets/admin')}}/images/user-dark.svg" alt="" class="mr-2"> Ronnie Mills</div></td>
                                                <td>ronnie.mills</td>
                                                <td>ronniemills@gmail.com</td>
                                                <td>Mar 9,2024</td>
                                                <td>Support Agents, Registered User</td>
                                                <td>
                                                    <ul class="action-btns">
                                                        <li><a href="{{route('user-edit')}}"><img src="{{ asset('web_assets/admin')}}/images/admin-edit.svg"></a></li>
                                                        <li><a href="#"><img src="{{ asset('web_assets/admin')}}/images/admin-delete.svg"></a></li>
                                                    </ul>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @endsection
 

           