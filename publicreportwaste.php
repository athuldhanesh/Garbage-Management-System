<?php
include 'publicheader.php';
?>


<?php

if(isset($_POST['submit']))
{
	extract($_POST);
	$dir = "uploads/";
	$file = basename($_FILES['image']['name']);
	$file_type = strtolower(pathinfo($file, PATHINFO_EXTENSION));
	$target = $dir.uniqid("image_").".".$file_type;

	if ($file_type == "jpg"OR $file_type=="JPG" OR $file_type == "jpeg"OR $file_type=="JPEG" OR $file_type == "png"OR $file_type=="PNG" OR $file_type == "jp"OR $file_type=="JP") {
	    if(move_uploaded_file($_FILES['image']['tmp_name'], $target))
	    {
			$qr1="insert into reportedwastedisposal values(null,'$place','$lat','$long','$target','0','pending')";
			insert($qr1);
			alert("Added Successfull");
			return redirect("publicreportwaste.php");
		}
	}
    else
    {
         alert ("file uploading failed invalid file format, file format =".$file_type);
    }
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
<style type="text/css">
</style>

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

<form method="post" enctype="multipart/form-data" style="padding-top: 10em;padding-left: 5em;">
	<h2 align="center"><u><strong>MANAGE REPORTED WASTE</strong></u></h2><br><br>
	<table>
		<tr>
			<td>
				
	<table align="center" class="table" style="width:800px">
		
		
		<tr>
			<th>Image</th>
			<td><input type="file" name="image" class="form-control" required=""></td>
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
		<td><a class="btn btn-info btn-sm" onclick="myFunction();">View Map</a></td>
		
		<tr>
			<td align="center" colspan="2"><input type="submit" name="submit" value="submit" class="btn btn-primary">
		</tr>
	</table>
</td>
<td>
	 <div id="dvMap" style="width: 600px; height: 400px"></div>

			</td>
		</tr>
	</table>
						<!-- <div class="wrapper">
							<div>
								<h2>Lovely<span>and Clean Elegant</span> </h2>
								<a href="#about" class="hvr-bounce-to-right read scroll">Read More</a>
							</div>
						</div> -->
					</div> <!-- .cd-radial-slider-content -->
				</li> 
			

<!-- 
<form method="post" enctype="multipart/form-data">
	<h2 align="center"><u><strong>MANAGE REPORTED WASTE</strong></u></h2><br><br>
	<table>
		<tr>
			<td>
				
	<table align="center" class="table" style="width:800px">
		
		
		<tr>
			<th>Image</th>
			<td><input type="file" name="image" class="form-control" required=""></td>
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
			<td align="center" colspan="2"><input type="submit" name="submit" value="submit" class="btn btn-primary pull-right">
		</tr>
	</table>
</td>
<td>
	 <div id="dvMap" style="width: 600px; height: 400px"></div>

			</td>
		</tr>
	</table> -->
	<h2 align="center"><u><strong>VIEW REPORTED WASTE</strong></u></h2><br><br>
	<table align="center" class="table" style="width: 1200px" cellpadding="20px">
		<tr>
			<th>Image</th>
			<th>Place</th>
			<th>Status</th>
			
		</tr>
		<tbody>
			<?php
			$q="select * from reportedwastedisposal";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
			<tr>
				<td><img style="height:100px; width:100px;" src="<?php echo $row['image'] ?>"></td>
				<td><?php echo $row['place'] ?></td>
				<td><?php echo $row['reported_status'] ?></td>
				<?php if($row['vehicle_id']!='0')
				{ ?>
				 <td><a href="https://maps.google.com?q=<?php echo $row['Latitude']?>,<?php echo $row['Longitude']?>" target="_blank" class="btn btn-success ">Track Waste</a></td>
				 <?php 
				}
				?>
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