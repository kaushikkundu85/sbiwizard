<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title>SBI</title>
    <style>
        .certificate_name{
            max-width:800px;
            margin:0px auto;
            border:none;
            border-bottom:1px dashed #5c9cb7;
            height:50px;
            font-size:14px;
            font-style:italic;
            text-align:center;
        }
        .postion{
            max-width:800px;
            margin:0px auto;
            border:none;
            border-bottom:1px dashed #5c9cb7;
            height:10px;
            font-size:14px;
            font-style:italic;
        }
    </style>
  </head>
  
  
  
  <body style="background: url('{{asset('Front/img/pdf_background.png')}}'); background-position:center center !important; background-size:cover !important; font-family: 'Roboto', sans-serif;">
    <center>
        <div class="pdf_logo" style="padding-top:250px;">
            <center><img  src="{{asset('Front/images2/logo.png')}}" width="400"></center>
        </div>
        

        <div class="certificate_wrappere">
            <h1 style="font-size:60px; color:#2a2859; letter-spacing:5px; padding-top:30px !important; margin:0px;">CERTIFICATE</h1>
             <p style="font-size:20px; text-align:center; color:#2a2859; letter-spacing:3px; margin:0px auto; padding:0px; line-height:30px; border-bottom:2px solid #2a2859; max-width:300px;">OF PARTICIPATION</p>
        </div>
        
        <div class="name_palce">
            <h2 style="color:#2a2859; text-transform:uppercase; letter-spacing:2px; margin-top:50px; font-size:20px;">This is hereby awarded to</h2>
            <br>
            <table border="" width="100%">
              <tr>
                <td width="30%"></td>
                <td width="40%"><input style="border:none; border-bottom:1px dashed #000; height:30px; width:100%; text-align:center;" type="text" width="100%" value="{{$user->first_name.' '.$user->last_name}}"></td>
                <td width="30%"></td>
              </tr>
            </table>
            
           <h2 style="color:#2a2859; text-transform:uppercase; letter-spacing:2px; font-size:20px;">&
           </h2>
           
           <table border="" width="100%">
              <tr>
                <td width="30%"></td>
                <td width="40%"><input style="border:none; border-bottom:1px dashed #000; height:30px; width:100%; text-align:center;" type="text" width="100%" value="{{$relative->first_name.' '.$relative->last_name}}"></td>
                <td width="30%"></td>
              </tr>
            </table>
           <!--<center><span class="position">{{$relative->first_name.' '.$relative->last_name}}</span></center>-->
           
           
           
           
        </div>

        <div class="footer_logo">
            <img style="padding-top:30px"  src="{{asset('Front/images2/logo.png')}}" width="400">
        </div>
        
    </center>
  </body>
</html>