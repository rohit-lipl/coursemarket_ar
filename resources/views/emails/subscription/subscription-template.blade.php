<table border="0" cellpadding="0" cellspacing="0" width="100%">
    <tbody>
       <tr>
          <td width="600" align="center">
             <table cellspacing="0" cellpadding="0" width="600">
                <tbody>
                   <tr>
                      <td valign="top" align="center">
                         <table cellspacing="0" width="100%" cellpadding="0" border="0">
                            <tbody>
                               <tr>
                                  <td valign="top" align="center" style="background:#f9f9f9">
                                    <table width="600" border="0" cellspacing="0" cellpadding="0">
                                       <tbody>
                                          <tr>
                                             <td valign="top" align="center" style="background:#f9f9f9;">
                                                <table width="600" align="center" border="0" cellspacing="0" cellpadding="0">
                                                   <tbody>
                                                     <tr>
                                                        <td height="20"></td>
                                                     </tr>
                                                     <tr>
                                                        <td align="center" valign="middle" style="font-size:0px;line-height:0px">
                                                           <img src="{{asset('web_assets/frontend/images/admin-logo.svg')}}" width="100" height="" style="display:block" alt="">
                                                        </td>
                                                     </tr>
                                                   
                                                     <tr>
                                                        <td height="20"></td>
                                                     </tr>

                                                     <tr>
                                                        <td valign="top" style="font-size:30px;line-height:1.3;font-weight:700;text-align:center; margin: 0; color:#2A4A6C; font-family:roboto">Congratulations {{$user->full_name??''}}</td>
                                                     </tr>

                                                     <tr>
                                                        <td height="5"></td>
                                                     </tr>

                                                     <tr>
                                                        <td align="center" valign="middle" width="490">
                                                           <table width="490" border="0" cellspacing="0" cellpadding="0">
                                                              <tbody>
                                                                <tr>
                                                                    <td align="center" valign="top" style="font-size: 18px; line-height: 26px; color: #0D0D0D; font-weight: 400; margin: 0;font-family: Roboto; "><b>You have successfully subscribed to {{env('APP_NAME')}} </td>
                                                                </tr>
                                                                <tr>
                                                                    <td align="center" valign="top" style="font-size: 18px; line-height: 26px; color: #0D0D0D; font-weight: 400; margin: 0;font-family: Roboto; "><b>Your Membership Plan is: {{$plan->name??''}} </td>
                                                                </tr>
                                                              </tbody>
                                                           </table>
                                                        </td>
                                                     </tr>

                                                   </tbody>
                                                </table>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                  </td>
                               </tr>
                            </tbody>
                         </table>
                      </td>
                   </tr>
                </tbody>
             </table>
          </td>
       </tr>
    </tbody>
 </table>