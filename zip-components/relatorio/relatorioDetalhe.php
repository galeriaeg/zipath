<section id="boxRelatorio" class="box-relatorio-detalhe" style="display:block">
  <h1>Relatório de clicks</h1><br />
  <?php

  include_once "conecta.php";


  $sql = "SELECT * FROM tz_url_criada WHERE diretorio_nome ='$busca'";
  $cons = $conexao->query($sql) or die($conexao->error);
  $totalreg = mysqli_num_rows($cons);
  while ($row = $cons->fetch_array()) {
    $id        =   $row['id'];
    $data_criacao  =  $row['data_criacao'];
    $diretorio_nome  =  $row['diretorio_nome'];
    $url_original  =  $row['url_original'];
    $url_nova    =  $row['url_nova'];
    $status      =  $row['status'];
    $qtde_acessos  =  $row['qtde_acessos'];
  }
  if (empty($totalreg)) {
    echo "<p>
    <b>&#9785; Ops! Link inexistente!</b><br />
		<br /><button onclick=\"fecha_relatorio();\" class='boton-padrao'>Fechar</button>
    </p>";
  } else {
    echo "<p>
					<strong>ID:</strong> $id <br />	
					<strong>Criado em:</strong> $data_criacao<br />
					<strong>Nome do link:</strong> $diretorio_nome <BR/>
					<strong>URL ZiPath:</strong> $url_nova<br />
					<strong>Quantidade de acessos:</strong> $qtde_acessos
					<br /><br />
					<button onclick=\"fecha_relatorio();\" class='boton-padrao'>Fechar</button>
          </p>
					";
  }
  ?>
</section>

<script>
  function fecha_relatorio() {
    window.location.href = 'home'
  }
</script>