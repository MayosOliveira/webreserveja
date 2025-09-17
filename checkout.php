
<?php require_once ("header.php"); ?>

<!-- SubHeader =============================================== -->
	<br>
    <div id="subheader">
    	<div id="sub_content">
    	 <h1 style="color: #818181;">Finalize sua reserva</h1>
            <div class="bs-wizard">
                <div class="col-xs-4 bs-wizard-step active">
                  <div style="color: #818181;" class="text-center bs-wizard-stepnum"><strong>1.</strong> Seus detalhes</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#0" class="bs-wizard-dot"></a>
                </div>
                               
                <div class="col-xs-4 bs-wizard-step active">
                  <div style="color: #818181;" class="text-center bs-wizard-stepnum"><strong>2.</strong> Pagamento</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="cart_2.php" class="bs-wizard-dot"></a>
                </div>
            
              <div class="col-xs-4 bs-wizard-step disabled">
                  <div style="color: #818181;" class="text-center bs-wizard-stepnum"><strong>3.</strong> Concluído!</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="cart_3.php" class="bs-wizard-dot"></a>
                </div>  
		</div><!-- End bs-wizard --> 
        </div><!-- End sub_content -->
	</div><!-- End subheader -->

<!-- End SubHeader ============================================ -->
    
<!-- Content ================================================== -->
<div class="container margin_60_35">
		<div class="row">
			<div class="col-md-3">
            
				<div class="box_style_2 hidden-xs info">
					<h4>Pagamento seguro <i class="icon_creditcard pull-right"></i></h4>
					<p>
						Pagamento 100% seguro e de confiança para a sua maior credibilidade e segurança.
					</p>
				</div><!-- End box_style_1 -->
                
				<div class="box_style_2 hidden-xs" id="help">
					<i class="icon_lifesaver"></i>
					<h4>Presisa de <span>ajuda?</span></h4>
					<a href="tel://004542344599" class="phone">(81) 99999-9999</a>
					<small>Segunda à Sábado 9h às 19h30</small>
				</div>
                
			</div><!-- End col-md-3 -->
            
			<div class="col-md-6">
				<div class="box_style_2">
					<h2 class="inner">Métodos de Pagamento</h2>
					<div class="payment_select">
						<label><input type="radio" value="" checked name="payment_method" class="icheck">Cartão de crédito</label>
						<i class="icon_creditcard"></i>
					</div>
					<div class="form-group">
						<label>Nome no cartão</label>
						<input type="text" class="form-control" id="name_card_order" name="name_card_order" placeholder="First and last name">
					</div>
					<div class="form-group">
						<label>Número do cartão</label>
						<input type="text" id="card_number" name="card_number" class="form-control" placeholder="Card number">
					</div>
					<div class="row">
						<div class="col-md-6">
							<label>Data de validade</label>
							<div class="row">
								<div class="col-md-6 col-sm-6">
									<div class="form-group">
										<input type="text" id="expire_month" name="expire_month" class="form-control" placeholder="mm">
									</div>
								</div>
								<div class="col-md-6 col-sm-6">
									<div class="form-group">
										<input type="text" id="expire_year" name="expire_year" class="form-control" placeholder="yyyy">
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6 col-sm-12">
							<div class="form-group">
								<label>Código de segurança</label>
								<div class="row">
									<div class="col-md-4 col-sm-6">
										<div class="form-group">
											<input type="text" id="ccv" name="ccv" class="form-control" placeholder="CCV">
										</div>
									</div>
									<div class="col-md-8 col-sm-6">
										<img src="img/icon_ccv.gif" width="50" height="29" alt="ccv"><small>Últimos 3 dígitos</small>
									</div>
								</div>
							</div>
						</div>
					</div><!--End row -->
					<div class="payment_select" id="paypal">
						<label><input type="radio" value="" name="payment_method" class="icheck">Pagamento com paypal</label>
					</div>
					<div class="payment_select nomargin">
						<label><input type="radio" value="" name="payment_method" class="icheck">Pagamento com boleto</label>
						<i class="icon-barcode-1"></i>
					</div>
				</div><!-- End box_style_1 -->
			</div><!-- End col-md-6 -->
            
			<div class="col-md-3" id="sidebar">
            	<div class="theiaStickySidebar">
				<div id="cart_box">
					<h3>Sua reserva <i class="icon_cart_alt pull-right"></i></h3>
					<table class="table table_summary">
					<tbody>
					<tr>
						<td>
							<a href="#0" class="remove_item"><i class="icon_minus_alt"></i></a> <strong></strong> Jardim Brasil
						</td>
						<td>
							<img width="80%" src="img/festacasamento.jpg" alt="foto" /> 
						</td>
						<td>
							<strong class="pull-right">R$1.500,00</strong>
						</td>
					</tr>
					</tbody>
					</table>
					<hr>
					<table class="table table_summary">
					<tbody>
					<tr>
						<td class="total">
							 TOTAL <span class="pull-right">R$1.500,00</span>
						</td>
					</tr>
					</tbody>
					</table>
					<hr>
					<a class="btn_full" href="checkout_finish.php">Confirmar reserva</a>
				</div><!-- End cart_box -->
                </div><!-- End theiaStickySidebar -->
			</div><!-- End col-md-3 -->
            
		</div><!-- End row -->
</div><!-- End container -->
<!-- End Content =============================================== -->


<?php require_once ("footer.php"); ?>