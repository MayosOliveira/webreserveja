<?php require_once ("header.php"); ?>

<!-- SubHeader =============================================== -->
    <div id="subheader">
    	<div id="sub_content">
    	 <h1 style="color: #818181;">Cadastro Espaço </h1>
         <p style="color: #818181;">Cadastre seu espaço para aumentar suas reservas.</p>
         <p></p>
        </div><!-- End sub_content -->
	</div><!-- End subheader -->
</section><!-- End section -->
<!-- End SubHeader ============================================ -->

<div class="container margin_50">
	<div class="row">
    	<div class="col-md-8 col-md-offset-2">
        	<form >
						<div class="row">
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Nome</label>
									<input type="text" class="form-control" id="name_contact" name="name_contact" placeholder="Nome">
								</div>
							</div>
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Capacidade</label>
									<input type="number" class="form-control" id="capacidade_local" name="capacidade_local" placeholder="Capacidade">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Contato</label>
									<input type="text" id="phone_contact" name="phone_contact" class="form-control " placeholder="Contato do responsável">
								</div>
							</div>
							<div class="col-md-6 col-sm-6">
								<div class="form-group">
									<label>Valor da reserva</label>
									<input type="text" id="valor_reserva" name="valor_reserva" class="form-control" placeholder="Valor da reserva">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Endereço</label>
                                   <input type="text" id="endereco" name="endereco" class="form-control" placeholder="Endereço">
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
									<label>Bairro</label>
                                   <input type="text" id="bairro" name="bairro" class="form-control" placeholder="Bairro">
								</div>
							</div>
						</div><!-- End row  -->
                        <div class="row">
							<div class="col-md-6">
								<div class="form-group">
                                	<label>Cidade</label>
                                   <input type="text" id="restaurant_city" name="restaurant_city" class="form-control" placeholder="Cidade">
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
                                	<label>Número</label>
	                                 <input type="number" id="numero_espaco" name="numero_espaco" class="form-control" placeholder="Nº">
								</div>
							</div>
						</div><!-- End row  -->
                        <div class="row">
							<div class="col-md-6">
								<div class="form-group">
                                	<label>Estado</label>
	                                    <select class="form-control" id="estado_postal_code" name="estado"> 
											    <option value="0" selected="" disabled="">Selecione o Estado</option> 
											    <option value="Acre">Acre</option> 
											    <option value="Alagoas">Alagoas</option> 
											    <option value="Amazonas">Amazonas</option> 
											    <option value="Amapá">Amapá</option> 
											    <option value="Bahia">Bahia</option> 
											    <option value="Ceará">Ceará</option> 
											    <option value="Distrito">Distrito Federal</option> 
											    <option value="Espírito">Espírito Santo</option> 
											    <option value="Goiás">Goiás</option> 
											    <option value="Maranhão">Maranhão</option> 
											    <option value="Mato Grosso">Mato Grosso</option> 
											    <option value="Mato Grosso do Sul">Mato Grosso do Sul</option> 
											    <option value="Minas Gerais">Minas Gerais</option> 
											    <option value="Pará">Pará</option> 
											    <option value="Paraíba">Paraíba</option> 
											    <option value="Paraná">Paraná</option> 
											    <option value="Pernambuco">Pernambuco</option> 
											    <option value="Piauí">Piauí</option> 
											    <option value="Rio de Janeiro">Rio de Janeiro</option> 
											    <option value="Rio Grande do Norte">Rio Grande do Norte</option> 
											    <option value="Rondônia">Rondônia</option> 
											    <option value="Rio Grande do Sul">Rio Grande do Sul</option> 
											    <option value="Roraima">Roraima</option> 
											    <option value="Santa Catarina">Santa Catarina</option> 
											    <option value="Sergipe">Sergipe</option> 
											    <option value="São Paulo">São Paulo</option> 
											    <option value="Tocantins">Tocantins</option> 
											</select>
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
                                	<label>Características</label>
                                   <input type="text" class="form-control" placeholder="Características"  id="caracteristicas" name="caracteristicas">
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
                                	<label>Descrição</label>
                                   <input type="text" class="form-control" placeholder="Descrição"  id="descricao" name="descricao">
								</div>
							</div>
						</div><!-- End row  -->
                        <div id="pass-info" class="clearfix"></div>
                        <div class="row">
                        	<div class="col-md-6">
									<label><input type="checkbox" name="mobile" value=""> Aceito <a href="termos_condicoes.php">termos e condições</a>.</label>
							</div>
                            </div><!-- End row  -->
                        <hr style="border-color:#ddd;">
                        <div class="text-center"><button class="btn_full_outline">Cadastrar</button></div>
					</form>
        </div><!-- End col  -->
    </div><!-- End row  -->
</div><!-- End container  -->
<!-- End Content =============================================== -->


<?php require_once ("footer.php"); ?>