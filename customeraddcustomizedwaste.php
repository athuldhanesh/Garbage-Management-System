<<?php
include 'customerheader.php';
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
			$qr1="insert into customwaste values(null,'$tw','$target','$tk','".$_SESSION['customer_id']."','$place','$lat','$long',curdate(),'pending')";
			insert($qr1);
			alert("Added Successfull");
			return redirect("customeraddcustomizedwaste.php");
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
						<div class="wrapper">
							
<form method="post" enctype="multipart/form-data" style="padding-top: 10em;padding-left: 5em;">
<table>
	<tr>
		<td>

	
	<h2 align="center"><u><strong>MANAGE CUSTOMIZED WASTE</strong></u></h2><br><br>
	<table align="center" class="table" style="width:500px">
		
		<tr>
			<th>Type of Waste</th>
			<td><input type="text" name="tw" class="form-control" required=""></td>
		</tr>
		<tr>
			<th>Image</th>
			<td><input type="file" name="image" class="form-control" required=""></td>
		</tr>
		<tr>
			<th>Total Kg</th>
			<td><input type="number" name="tk" class="form-control" required=""></td>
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
		<td><a onclick="myFunction();" class="btn btn-info btn-sm">View Map</a></td>
		
		<tr>
			<td align="center" colspan="2"><input type="submit" name="submit" value="submit" class="btn btn-primary pull-right">
		</tr>
	</table>
		</td>
		<td>
	 <div id="dvMap" style="width: 600px; height: 400px"></div>
	 </td>
	</tr>
</table>
</form>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 
			

<form>
	<h2 align="center"><u><strong>VIEW CUSTOMIZED WASTE</strong></u></h2><br><br>
	<table align="center" class="table" style="width: 1200px" cellpadding="20px">
		<tr>
			<th>Type of Waste</th>
			<th>Image</th>
			<th>Total Kg</th>
			<th>Place</th>
			<th>Date</th>
			<th>Status</th>
			
		</tr>
		<tbody>
			<?php
			$q="select * from customwaste where customer_id='".$_SESSION['customer_id']."'";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
			<tr>
				<td><?php echo $row['type_of_waste'] ?></td>
				<td><img style="height:100px; width:100px;" src="<?php echo $row['image'] ?>"</td>
				<td><?php echo $row['total_kg'] ?></td>
				<td><?php echo $row['place'] ?></td>
				<td><?php echo $row['request_date'] ?></td>
				<td><?php echo $row['request_status'] ?></td>
				<?php if($row['request_status']=="pending")
				{
					?>
				
				<td style="padding: 20px"><a href="customerviewquotation.php?id=<?php echo $row['custom_waste_id'] ?>" class="btn btn-success pull-right">View Quotation</td>
					<?php
				} ?>
				<!-- <td><a href="https://maps.google.com?q=<?php echo $row['Latitude']?>,<?php echo $row['Longitude']?>" target="_blank" class="btn btn-success ">Track Vehicle</a></td> -->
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