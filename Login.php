<?php
include 'publicheader.php';
?>


<?php

if(isset($_POST['login']))
{
	extract($_POST);
	$qr="SELECT * from login where username='$username' AND password='$password'";
	$res=select($qr);
	if(sizeof($res)>0)
	{
		$id=$res[0]['logid'];
		$_SESSION['login_id']=$id;
		if($res[0]['usertype']=='admin')
		{
			return redirect('adminhome.php');
			
		}
		else if($res[0]['usertype']=='vehicle')
		{
			$q1="select * from vehicle where logid='$id'";
			alert($q1);
 			$res1=select($q1);
 			// alert($res1[0]['vehicleid']);
 			if(sizeof($res1)>0)
			{
				$_SESSION['vehicle_id']=$res1[0]['vechicleid'];
				return redirect('vehiclehome.php');
			}
		}
		else if($res[0]['usertype']=='customers')
		{
			$q1="select * from customer where logid='$id'";
 			$res1=select($q1);
 			if(sizeof($res1)>0)
			{
				$_SESSION['customer_id']=$res1[0]['customer_id'];
				return redirect('customerhome.php');
			}
		}
		
		else
		{
			alert("Invalid Username and Password");
		}
	}
	else
	{
		alert("Invalid Username and Password");
	}


}



?>

<li class="visible"> 
					<div class="svg-wrapper">
						<svg viewBox="0 0 1400 800">
							<title>Animated SVG</title>
							<defs>
								<clipPath id="cd-image-1">
									<circle id="cd-circle-1" cx="110" cy="400" r="1364"/>
								</clipPath>
							</defs> 
							<image height='1000px' width="1400px" clip-path="url(#cd-image-1)" xlink:href="images/3.jpeg"></image>
						</svg>
					</div> <!-- .svg-wrapper --> 
					<div class="cd-radial-slider-content">
						<div class="wrapper">
							<div>
								<center>
<h1 style="color:#000">Login</h1>
<form method="post">
<table class="table" style="width:500px;color: #000; font-size: 20px;">
	<tr>
		<td>Username</td>
		<td><input type="text" class="form-control" name="username" required></td>
	</tr>
	<tr>
		<td>Password</td>
		<td><input type="password" class="form-control" name="password" required></td>
	</tr>
	<tr>
		<td colspan="2" align="center"><input type="submit" class="btn btn-success" name="login" value="Login"></td>
	</tr>
</table>
</form>
</center>
							</div>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 
			



<?php
include 'footer.php'
?>