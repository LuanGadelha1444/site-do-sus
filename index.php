<?php
  include("conexao.php");
  $unidades = mysqli_query($conexao, "SELECT id_unidade, nome FROM unidade");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Saúde para todos – Agende seu atendimento</title>
  <meta name="description" content="Agende consultas, vacinas e exames na sua unidade de saúde.">
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <aside class="lateral">
    <a class="marca" href="#inicio">
      <img src="images/logo.svg" alt="" width="44" height="44">
      <span>Saúde para todos</span>
    </a>

    <div class="lateral__texto">
      <h2>Agende seu atendimento</h2>
      <p>Preencha os dados no formulário. A unidade entra em contato para confirmar o dia e o horário.</p>
      <p class="dica">Tenha em mãos seu CPF. O Cartão Nacional de Saúde ajuda, mas não é obrigatório.</p>
    </div>

    <nav class="lateral__menu" aria-label="Principal">
      <ul>
        <li><a href="#inicio">Início</a></li>
        <li><a href="#servicos">Serviços</a></li>
        <li><a href="#agendar">Formulário</a></li>
        <li><a href="#contato">Contato</a></li>
      </ul>
    </nav>

    <p class="urgencia">Urgência? Ligue <strong>192</strong> (SAMU)</p>
  </aside>

  <div class="conteudo">
    <main class="miolo">

      <section class="secao" id="inicio">
        <h1>Atendimento gratuito para toda a população.</h1>
        <p class="lead">Marque consulta, vacina ou exame pela internet e receba a confirmação da sua unidade de saúde.</p>
        <a class="botao" href="#agendar">Ir para o formulário</a>
        <img class="hero" src="images/hero.svg" alt="Ilustração de uma cruz de saúde com linha de batimento" width="640" height="300">
      </section>

      <section class="secao" id="servicos">
        <h2>O que você pode agendar</h2>
        <ul class="servicos">
          <li>
            <img src="images/icone-consulta.svg" alt="" width="48" height="48">
            <div>
              <h3>Consulta</h3>
              <p>Clínica geral, pediatria, saúde da mulher e acompanhamento de doenças crônicas.</p>
            </div>
          </li>
          <li>
            <img src="images/icone-vacina.svg" alt="" width="48" height="48">
            <div>
              <h3>Vacinação</h3>
              <p>Vacinas do calendário nacional para crianças, adultos e idosos.</p>
            </div>
          </li>
          <li>
            <img src="images/icone-exame.svg" alt="" width="48" height="48">
            <div>
              <h3>Exames</h3>
              <p>Coleta de exames de sangue, urina e outros pedidos pelo seu médico.</p>
            </div>
          </li>
        </ul>
      </section>

      <section class="secao" id="agendar">
        <h2>Formulário de agendamento</h2>

        <form class="folha" action="cadastro.php" method="post">

          <fieldset class="etapa">
            <legend><span class="num">1</span>Seus dados</legend>

            <div class="campo cheio">
              <label for="nome">Nome completo</label>
              <input type="text" id="nome" name="nome" autocomplete="name" required>
            </div>

            <div class="campo">
              <label for="cpf">CPF</label>
              <input type="text" id="cpf" name="cpf" inputmode="numeric" placeholder="000.000.000-00" pattern="\d{3}\.?\d{3}\.?\d{3}-?\d{2}" required>
            </div>

            <div class="campo">
              <label for="nascimento">Data de nascimento</label>
              <input type="date" id="nascimento" name="nascimento" autocomplete="bday" required>
            </div>

            <div class="campo">
              <label for="cns">Cartão Nacional de Saúde <span class="opcional">(opcional)</span></label>
              <input type="text" id="cns" name="cns" inputmode="numeric" placeholder="15 dígitos" pattern="\d{15}">
            </div>

            <div class="campo">
              <label for="telefone">Telefone com DDD</label>
              <input type="tel" id="telefone" name="telefone" autocomplete="tel" placeholder="(00) 00000-0000" required>
            </div>

            <div class="campo cheio">
              <label for="email">E-mail <span class="opcional">(opcional)</span></label>
              <input type="email" id="email" name="email" autocomplete="email">
            </div>
          </fieldset>

          <fieldset class="etapa">
            <legend><span class="num">2</span>Seu atendimento</legend>

            <div class="opcoes cheio">
              <div class="opcao">
                <input type="radio" id="tipo-consulta" name="tipo" value="consulta" required>
                <label for="tipo-consulta"><span><strong>Consulta</strong><small>Médico ou enfermeiro</small></span></label>
              </div>
              <div class="opcao">
                <input type="radio" id="tipo-vacina" name="tipo" value="vacina">
                <label for="tipo-vacina"><span><strong>Vacina</strong><small>Calendário nacional</small></span></label>
              </div>
              <div class="opcao">
                <input type="radio" id="tipo-exame" name="tipo" value="exame">
                <label for="tipo-exame"><span><strong>Exame</strong><small>Coleta e retirada</small></span></label>
              </div>
            </div>

            <div class="campo cheio">
              <label for="unidade">Unidade de saúde</label>
              <select id="unidade" name="unidade" required>
                <option value="" selected disabled>Escolha a unidade</option>
                <?php while($u = mysqli_fetch_assoc($unidades)){ ?>
                <option value="<?php echo $u['id_unidade']; ?>"><?php echo htmlspecialchars($u['nome']); ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="campo">
              <label for="data">Data preferida</label>
              <input type="date" id="data" name="data" required>
            </div>

            <div class="campo">
              <label for="turno">Turno</label>
              <select id="turno" name="turno" required>
                <option value="" selected disabled>Escolha o turno</option>
                <option value="manha">Manhã</option>
                <option value="tarde">Tarde</option>
              </select>
            </div>

            <div class="aceite cheio">
              <input type="checkbox" id="prioridade" name="prioridade">
              <label for="prioridade">Preciso de atendimento prioritário (idoso, gestante, pessoa com deficiência).</label>
            </div>

            <div class="campo cheio">
              <label for="mensagem">Observações <span class="opcional">(opcional)</span></label>
              <textarea id="mensagem" name="mensagem" rows="4" placeholder="Conte o que for importante para a unidade saber."></textarea>
            </div>
          </fieldset>

          <fieldset class="etapa">
            <legend><span class="num">3</span>Confirmação</legend>

            <div class="aceite cheio">
              <input type="checkbox" id="lgpd" name="lgpd" required>
              <label for="lgpd">Autorizo o uso dos meus dados apenas para agendar e confirmar este atendimento.</label>
            </div>

            <button class="botao botao--cheio cheio" type="submit">Enviar pedido de agendamento</button>
          </fieldset>
        </form>
      </section>

      <section class="secao" id="contato">
        <h2>Fale com a gente</h2>
        <div class="contato">
          <p><strong>Disque Saúde</strong><a href="tel:136">136</a>Ligação gratuita</p>
          <p><strong>Urgência</strong><a href="tel:192">192</a>SAMU</p>
          <p><strong>Nas unidades</strong>Segunda a sexta<br>7h às 17h</p>
        </div>
      </section>

      <footer class="rodape">
        <p>Site de exemplo, não oficial. Os dados e as unidades são fictícios.</p>
      </footer>

    </main>
  </div>

</body>
</html>
