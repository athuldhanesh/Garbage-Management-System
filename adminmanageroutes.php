<?php
include 'adminheader.php';
?>

<?php

if(isset($_POST['submit']))
{
	extract($_POST);
	$qr1="insert into routes values(null,'$name','$splace','$eplace','$details')";
	insert($qr1);
	alert("Registration Successfull");
	return redirect("adminmanageroutes.php");
}

?>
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
						<form method="post" style="padding-top: 100px;">
	<br><br>
	<h2 align="center" style="padding-left: 35%;"><u><strong>MANAGE ROUTE</strong></u></h2>
	<br>
	<table align="center" style="width: 500px" class="table">
		<tr>
			<th>Name</th>
			<td><input type="text" name="name" class="form-control" required="" ></td>
		</tr>
		
		<tr>
			<th>Starting Place</th>
			<td><input type="text" name="splace" class="form-control" required="" ></td>
		</tr>
		<tr>
			<th>Ending Place</th>
			<td><input type="text" name="eplace" class="form-control" required="" ></td>
		</tr>
		<tr>
			<th>Details</th>
			<td><textarea name="details" required></textarea></td>
		</tr> 
		<!-- <td><a onclick="myFunction();">View Map</a></td> -->
		
		<!-- <td><a onclick="myfun();">View Map</a></td> -->
		<tr>
			<td align="center" colspan="2"><input type="submit" name="submit" name="submit" value="submit" class="btn btn-primary pull-right">
		</tr>
	</table>
						</form>
						</div>
					</div> <!-- .cd-radial-slider-content -->
				</li> 
				
<form>
<!-- 
 <div id="dvMap" style="width: 600px; height: 400px"></div> -->
 <h2 align="center"><u><strong>VIEW ROUTE</strong></u></h2><br><br>
	<table align="center" class="table" style="width: 1000px;">
		
		<tr >
			<th style="padding: 20px">Name</th>
			<th style="padding: 20px">Starting Place</th>
			<th style="padding: 20px">Ending Place</th>
			<th style="padding: 20px">Details</th>
		</tr>
		<tbody>
			<?php 
 		$q="select * from routes";
 		$res=select($q);
 		foreach($res as $row)
 		{

 		?>
			<tr>
				<td style="padding: 20px"><?php echo $row['name']; ?></td>
				<td style="padding: 20px"><?php echo $row['startingplace']; ?></td>
				<td style="padding: 20px"><?php echo $row['endingplace']; ?></td>
				<td style="padding: 20px"><?php echo $row['detailofroutes']; ?></td>
			</tr>
			<?php
 		}
 		?>
		</tbody>
	</table>
</form>
<<?php
include 'footer.php';
?>