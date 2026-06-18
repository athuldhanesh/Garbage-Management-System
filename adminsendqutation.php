<?php
include 'adminheader.php';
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
	<h3 align="center"><u>SEND QUOTATION</u></h3>
	<table align="center" class="table" style="width: 600px">
		<tr>
			<th>Amount</th>
			<td><input type="text" name="amt" required="" class="form-control"></td>
		</tr>
		<tr>
			<td align="center" colspan="2">
				<input type="submit" name="submit" value="send">
			</td>
		</tr>
	</table><br><br>
	<table align="center" class="table">
		<h3 align="center"><u>VIEW QUOTATION</u></h3>
		<tr>
			<td>Waste Type</td>
			<td>Amount</td>
		</tr>
		<tbody>
			{% for row in data['viewqutation'] %}
			<tr>
				<td>{{row['type_of_waste']}}</td>
				<td>{{row['total_amount']}}</td>
			</tr>
			{%endfor%}
		</tbody>
		
	</table>
</form><br><br><br><br>

<?php include 'footer.php';
 ?>