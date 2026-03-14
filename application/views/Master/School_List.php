	<div class="main-container">
		<div class="pd-ltr-20">

			<div class="card-box mb-30">
				<h2 class="h4 pd-20" style="display: flex;">Best Selling Products</h2>
				<table class="table">
					<thead>
						<tr>
							<th>S.NO</th>
							<th>Campus</th>

						</tr>
					</thead>
					<?php
					$I = 1;
					foreach ($Campus_Details as $Campus_Detail) {
					?>
						<tbody>

							<td><?php echo $I ?></td>
							<td><?php echo $Campus_Detail->Lcode ?></td>

						</tbody>

					<?php

						$I++;
					}
					?>

				</table>
			</div>

			