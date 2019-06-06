	<?php
        switch($Login->IsLogged()){
        	case true:
        	?>
        				</div>
					</div>
				</section>
				<footer class="footer">
					<div class="container">
						<?php echo $Navegation->FooterMenu(); ?>
						<div class="content has-text-centered">
							<div class="columns is-mobile is-centered">
								<div class="field is-grouped is-grouped-multiline"><?php echo FOOTER; ?></div>
							</div>
						</div>
					</div>
				</footer>
				<!-- plugins:js -->
				<!--<script async type="text/javascript" src="assets/js/bulma.js"></script>-->
				<!-- endinject -->
				<!-- Plugin js for all those pages-->
				<!--<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>-->
				<!-- End plugin js for all those page-->
				<!-- Custom js for all pages-->
				<!--<script src="assets/js/dropify.js"></script>-->
				<!--<script src="assets/js/menu.js"></script>-->
				<!-- End custom js for all pages-->
        	<?php
        	break;

        	case false:
        	?>
        				</div>
						<div class="hero-foot">
							<div class="container">
								<div class="content has-text-centered"><?php echo FOOTER; ?></div>
							</div>
						</div>
					</div>
				</section>
				<?php
	       	break;
        }
    ?>
    <script language="javascript">
		function Cancel(){
			window.location.reload();
		}
	</script>