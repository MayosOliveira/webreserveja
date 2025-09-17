
      <!-- Footer ================================================== -->
    <footer>
        <div class="row">
            <div class="col-md-12">
                <div id="social_footer">
                    <p>
                        © Copyright - 2018 - Reserve Já - Todos os Direitos Reservados. 
                        Criado por <a href="https://www.mayosoliveira.website"> Mayos Oliveira.</a>
                    </p>
                </div>
            </div>
        </div><!-- End row -->
    </div><!-- End container -->
    </footer>
    <!-- End Footer =============================================== -->

<div class="layer"></div><!-- Mobile menu overlay mask -->

<!-- Login modal -->   
<div class="modal fade" id="login_2" tabindex="-1" role="dialog" aria-labelledby="myLogin" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content modal-popup">
				<a href="#" class="close-link"><i class="icon_close_alt2"></i></a>
				<form action="conta.php" class="popup-form" id="myLogin">
                	<div class="login_icon"><i class="icon_lock_alt"></i></div>
					<input type="text" class="form-control form-white" placeholder="Usuário">
					<input type="password" class="form-control form-white" placeholder="Senha">
					<div class="text-left">
						<a href="#">Esqueceu sua senha?</a>
					</div>
					<button type="submit" class="btn btn-submit">Entrar</button>
				</form>
			</div>
		</div>
	</div><!-- End modal -->   

<!-- Mascarar Celular -->

 <script type="text/javascript">
    function mascarar(celular){
      if (celular.value.length == 0)
      celular.value = '(' + celular.value;

      if (celular.value.length == 3)
      celular.value = celular.value + ') ';

      if (celular.value.length == 10)
      celular.value = celular.value + '-';
}

  </script>
  <br>
  <br>

<!-- End Marcarar Celular -->

    
<!-- Register modal -->   
<div class="modal fade" id="register" tabindex="-1" role="dialog" aria-labelledby="myRegister" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content modal-popup">
				<a href="#" class="close-link"><i class="icon_close_alt2"></i></a>
				<form action="#" class="popup-form" id="myRegister">
                	<div class="login_icon"><i class="icon_lock_alt"></i></div>
					<input type="text" class="form-control form-white" placeholder="Nome Completo">
          <input type="cel" class="form-control form-white" placeholder="Celular" maxlength="15" onkeypress="mascarar(this)" name="celular">
                    <input type="email" class="form-control form-white" placeholder="Email">
                    <input type="text" class="form-control form-white" placeholder="Senha"  id="password1">
                    <input type="text" class="form-control form-white" placeholder="Confirmar senha"  id="password2">
                    <div id="pass-info" class="clearfix"></div>
					<div class="checkbox-holder text-left">
						<div class="checkbox">
							<input type="checkbox" value="accept_2" id="check_2" name="check_2" />
							<label for="check_2"><span>Eu concordo com o <strong>Termos &amp; Condições</strong></span></label>
						</div>
					</div>
					<button type="submit" class="btn btn-submit">Registrar</button>
				</form>
			</div>
		</div>
	</div><!-- End Register modal -->
    
<!-- COMMON SCRIPTS -->
<script src="js/jquery.js"></script>
<script src="js/common_scripts_min.js"></script>
<script src="js/functions.js"></script>
<script src="assets/validate.js"></script>

<!-- SPECIFIC SCRIPTS -->
<script src="js/video_header.js"></script>
<script>
$(document).ready(function() {
	'use strict';
   	  HeaderVideo.init({
      container: $('.header-video'),
      header: $('.header-video--media'),
      videoTrigger: $("#video-trigger"),
      autoPlayVideo: true
    });    

});
</script>

</body>

  <!-- Botão Voltar ao Topo -->

       <div style='float:right;'>
        <a href='#'>
        <img src='img/topoo.png' style='display:scroll; position:fixed; bottom:5px; right:5px;' title='Voltar ao Topo da Página'/>
        </a>
    </div>
  <!-- End Botão Voltar ao Topo -->
</html>