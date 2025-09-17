<?php require_once ("header.php"); ?>

<!-- SubHeader =============================================== -->
	<br>
    <div id="subheader">
    	<div id="sub_content">
    	    <br>
    	 <h1 style="color: #818181;">Reserva concluída</h1>
    	 <br>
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
            
              <div class="col-xs-4 bs-wizard-step active">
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
		<div class="col-md-offset-3 col-md-6">
			<div class="box_style_2">
				<h2 class="inner">Reserva realizada!</h2>
				<div id="confirm">
					<i class="icon_check_alt2"></i>
					<h3>Obrigado!</h3>
					<p>
						Pronto, agora pe é aguardar o dia e horário reservado e aproveitar o espaço. Agradecemos a sua preferência por nossos espaços e esperamos mais você por aqui.
					</p>
				</div>
				<h4>Resumo</h4>
				<table class="table table-striped nomargin">
				<tbody>
				<tr>
					<td>
						<strong></strong> Jardim Brasil
					</td>
					</tr>
					<tr>
					<td>
						<img width="80%" src="img/festacasamento.jpg" alt="foto" /> 
					</td>
					</tr>
			    <tr>
					<td>
						 Horário reserva <a href="#" class="tooltip-1" data-placement="top" title="" data-original-title="Horário da reserva 16:00h!"><i class="icon_question_alt"></i></a>
					</td>
					</tr>
					<tr>
					<td>
						Data da reserva: <strong class="pull-right">18/11/2018</strong>
					</td>
				</tr>
				<tr>
					<td class="total_confirm">
						 TOTAL
					</td>
					<td class="total_confirm">
					    <span class="pull-right">R$1.500,00</span>
					</td>
				</tr>
				</tbody>
				</table>
			</div>
		</div>
	</div><!-- End row -->
</div><!-- End container -->
<!-- End Content =============================================== -->


<?php require_once ("footer.php"); ?>