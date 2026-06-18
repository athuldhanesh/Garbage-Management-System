<<?php
include 'adminheader.php';
?>


<?php

if(isset($_POST['submit']))
{
	extract($_POST);
	echo $qr1="insert into login values(null,'$uname','$pwd','vehicle')";
	$id=insert($qr1);
	echo $qr1="insert into vehicle values(null,'$id','$rname','$dname','$place','$lat','$long','pending','$dno')";
	insert($qr1);
	alert("Registration Successfull");
	return redirect("adminmanagevehicle.php");
}

?>

<br><br><br>

<script type="text/javascript" src="http://maps.googleapis.com/maps/api/js?key=AIzaSyD3MPnSnyWwNmpnVEFkaddVvy_GWtxSejs&sensor=false"></script>
    <script type="text/javascript">
        // window.onload = function () {
        	function myFunction(){
            var mapOptions = {
                center: new google.maps.LatLng(9.9763482, 76.286272),
                zoom: 14,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            var infoWindow = new google.maps.InfoWindow();
            var latlngbounds = new google.maps.LatLngBounds();
            var map = new google.maps.Map(document.getElementById("dvMap"), mapOptions);
            google.maps.event.addListener(map, 'click', function (e) {
                alert("Latitude: " + e.latLng.lat() + "\r\nLongitude: " + e.latLng.lng());
             	document.getElementById('lati').value = e.latLng.lat();
                document.getElementById('longi').value = e.latLng.lng();
           

            });
        }
    </script>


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
							
<form method="post" style="padding: 1em;">
	<h2 align="center" style="padding-top: 50px;"><u><strong>MANAGE VEHICLE</strong></u></h2><br><br>
	<table class="table" style="width:800px;">
		<tr>
			<td>

		
	<table align="center" class="table" style="width:800px">
		<tr>
			<th>Route Name</th>
			<td><select name="rname" required=" " class="form-control" >
				<option>Select</option>
				<?php 
 		$q="select * from routes";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
				<option value="<?php echo $row['Route_id']; ?>"><?php echo $row['name']?></option>
				<?php
 		}
 		?>
			</select></td>
		</tr>
		<tr>
			<th>Driver name</th>
			<td><input type="text" name="dname" class="form-control" required=""></td>
		</tr>
		<tr>
			<th>Place</th>
			<td><input type="text" name="place" class="form-control" required=""></td>
		</tr>
		<tr>
			<th>Latitude</th>
			<td><input type="text" name="lat" class="form-control" required="" id="lati"></td>
		</tr>
		
		<tr>
			<th>Logitude</th>
			<td><input type="text" name="long" class="form-control" required="" id="longi"></td>
		</tr>
		<td><a onclick="myFunction();">View Map</a></td>
		<tr>
			<th>Driver Number</th>
			<td><input type="text" name="dno" required="" class="form-control"></td>
		</tr>
		<tr>
			<th>User name</th>
			<td><input type="text" name="uname" required="" class="form-control"></td>
		</tr>
		<tr>
			<th>Password</th>
			<td><input type="Password" name="pwd" required="" class="form-control"></td>
		</tr>
		<tr>
			<td align="center" colspan="2"><input type="submit" name="submit" value="submit" class="btn btn-primary pull-right">
		</tr>
	</table>
			</td>
			<td>
	 <div id="dvMap" style="width: 400px; height: 400px"></div>
	 </td>
		</tr>
	</table>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 

	<h2 align="center"><u><strong>VIEW VEHICLES</strong></u></h2><br><br>
	<table align="center" class="table" style="width: 1200px" cellpadding="20px">
		<tr>
			<th>Route Name</th>
			<th>Driver Name</th>
			<th>Driver number</th>
			<th>Action</th>
		</tr>
		<tbody>
			<?php
			$q="select * from vehicle inner join routes using (Route_id)";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
			<tr>
				<td><?php echo $row['name'] ?></td>
				<td><?php echo $row['driver_name'] ?></td>
				<td><?php echo $row['Driver_number'] ?></td>
				<td><a href="https://maps.google.com?q=<?php echo $row['Latitude']?>,<?php echo $row['Longitude']?>" target="_blank" class="btn btn-success ">Track Vehicle</a></td>
			</tr>
			<?php
		} ?>
		</tbody>
	</table>
</form>
<br><br><br>
<?php
include 'footer.php';
?>