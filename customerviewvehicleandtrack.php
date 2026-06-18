<<?php
include 'customerheader.php';
?>
<li class="visible" style="max-height: 370px;"> 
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
								<h2>Clean<span>and Green city</span> </h2>
								<!-- <a href="#about" class="hvr-bounce-to-right read scroll">Read More</a> -->
							</div>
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
			 $q="select * from vehicle inner join routes using (Route_id) where vehicle.route_id=(select route_id from activewaste where customer_id='".$_SESSION['customer_id']."')";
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