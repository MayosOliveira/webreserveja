<?php require_once ("header.php"); ?>,

<div id="subheader">
	<div id="sub_content">
		<br>
		<h1 style="color: #818181;">Jardim Brasil</h1>
		<h3 style="color: #818181;"> Festa Casamento / Festa 15 anos</h3>
	</div><!-- End sub_content -->
</div><!-- End subheader -->
<!-- End SubHeader ============================================ -->

<!-- Content ================================================== -->
<div class="container margin_50_35">
	<div class="row">
		<div class="col-md-6">
			<p>
				<a style="width: 40%;" href="espacos.php" class="btn_side"><i class="icon-ccw-1"></i> Voltar aos Espaços</a>
			</p>
			<div id="filters_col">
				<h3 style="text-align: justify;">Espaço</h3>
				<br>
				<div class="mobileMenu" id="collapseFilters">
					<div class="filter_type">
						<br>
						<br>
						<img style="width: 100%;" src="img/festacasamento.jpg" alt="">
					</div>
				</div><!--End collapse -->
			</div><!--End filters col-->
		</div><!--End col-md -->

		<div class="col-md-6">

			<div id="tools">
				<div class="row">
					<div class="col-md-6 col-sm-6 col-xs-8">
						<div class="filter_type">
							<h4 style="margin-left: 10px;">Descrição</h4>
						</div>
					</div>
				</div>
			</div><!--End tools -->

		<div class='strip_list wow fadeIn' data-wow-delay='0.1s'>
	<div class='row'>
		<div class='col-md-9 col-sm-9'>
			<div class='desc'>
				<div class='rating'>
				</div>
				<h3>Jardim Brasil</h3>
				<div class='type'>
					Um espaço muito grande e climatizado.
				</div>
				<div class='type'>
					<b>Capacidade máxima do espaço: 100 pessoas.</b>
				</div>
				<div class='location'>
					Av. Transamazônica, 405, Jardim Brasil II, Olinda, PE/Brasil. <br>
					<br>
					<span style="color: green;" class='opening'>Valor: R$ 1.500.00</span>
				</div>
				<br>
			</div>
		</div>
		<div class='col-md-3 col-sm-3'>
			<div class='go_to'>
			</div>
		</div>
	</div><!-- End row-->

<style>
	.modalDialog {
	  position: fixed;
	  font-family: Arial, Helvetica, sans-serif;
	  top: 0;
	  right: 0;
	  bottom: 0;
	  left: 0;
	  background: rgba(0, 0, 0, 0.8);
	  z-index: 99999;
	  opacity: 0;
	  -webkit-transition: opacity 400ms ease-in;
	  -moz-transition: opacity 400ms ease-in;
	  transition: opacity 400ms ease-in;
	  pointer-events: none;
	}
	.modalDialog:target {
	  opacity: 1;
	  pointer-events: auto;
	}
	.modalDialog > div {
	  width: 400px;
	  position: relative;
	  margin: 10% auto;
	  padding: 5px 20px 13px 20px;
	  border-radius: 10px;
	  background: #fff;
	  background: -moz-linear-gradient(#fff, #999);
	  background: -webkit-linear-gradient(#1a222f, #1a222f);
	  background: -o-linear-gradient(#fff, #999);
	}
	.close {
	  background: #606061;
	  color: #FFFFFF;
	  line-height: 25px;
	  position: absolute;
	  right: -12px;
	  text-align: center;
	  top: -10px;
	  width: 24px;
	  text-decoration: none;
	  font-weight: bold;
	  -webkit-border-radius: 12px;
	  -moz-border-radius: 12px;
	  border-radius: 12px;
	  -moz-box-shadow: 1px 1px 3px #000;
	  -webkit-box-shadow: 1px 1px 3px #000;
	  box-shadow: 1px 1px 3px #000;
	}
	.close:hover {
	  background: #00d9ff;
	}
</style>
<br>
<center><div class="btn btn-primary"><a style="color: #f9f9f9; padding: 10px 90px;" href="#openModal">Confirmar reserva</a></div></center>
	<div id="openModal" class="modalDialog">
	  <div>
	    <a href="#close" title="Close" class="close">X</a>
	    <h2 style="color: #f9f9f9; text-align: center;">Agendamento</h2>
	    <p style="color: #f9f9f9; text-align: center;">Preencha Corretamente.</p>
	    
	    <form action="checkout.php" method="POST">
	    <input style="background-color: transparent;"  type="date" class="form-control" id="data_contact" name="nome" placeholder="Data" required>
	    <input style="background-color: transparent;" type="time" class="form-control" id="time_contact" name="nome" placeholder="Horário" required>
	    <br>
	    <div class="text-center"><input class="btn_full_outline" type="submit" name="method" value="Confirmar" /></div>
	    <br>
	    <div class="text-center"><a style="color: #f9f9f9; padding: 10px 90px;" href="#close">Cancelar</a></div>
	  </div>
	</div>
	</form>

</div>
		</div><!-- End col-md-9-->

	</div><!-- End row -->
</div><!-- End container -->
<!-- End Content =============================================== -->

<?php require_once ("footer.php"); ?>