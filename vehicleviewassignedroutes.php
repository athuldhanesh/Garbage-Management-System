<?php
include 'vehicleheader.php';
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
<form method="post">
	<h2 align="center"><u><strong>VIEW ASSIGNED ROUTES</strong></u></h2><br>

	<table align="center" class="table" style="width: 1000px;">
		
		<tr >
			<th style="padding: 20px">Name</th>
			<th style="padding: 20px">Starting Place</th>
			<th style="padding: 20px">Ending Place</th>
			<th style="padding: 20px">Details</th>
		</tr>
		<tbody>
			<?php 
 		$q="select * from routes where route_id=(select route_id from vehicle where vechicleid='".$_SESSION['vehicle_id']."')";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
			<tr>
				<td style="padding: 20px"><?php echo $row['name']; ?></td>
				<td><a href="https://maps.google.com?q=<?php echo $row['startingplace']?>,<?php echo $row['startingplace']?>" target="_blank" class="btn btn-success ">Click Me</a></td>
				<td><a href="https://maps.google.com?q=<?php echo $row['endingplace']?>,<?php echo $row['endingplace']?>" target="_blank" class="btn btn-success ">Click Me</a></td>
				<!-- <td style="padding: 20px"><?php echo $row['startingplace']; ?></td>
				<td style="padding: 20px"><?php echo $row['endingplace']; ?></td> -->
				<td style="padding: 20px"><?php echo $row['detailofroutes']; ?></td>
			</tr>
			<?php
 		}
 		?>
		</tbody>
	</table>
</form><br><br><br><br>
<?php
include 'footer.php';
?>