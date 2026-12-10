<?php
	require_once "conexao.php";

	
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="css/global.css">
	<link rel="stylesheet" href="css/index.css">
	<title>Blognícius</title>
</head>
<body>
	<div id="container">
		<header id="cabecalho">
			<h2>Blognícius</h2>
			<h3>"Meu pequeno e informatizado emaranhado de pensamentos."</h3>
			<p><?php echo date("j").(date("j") == 1 ? ".º" : "")." de ".numeroParaMes(date("n")).date(" \d\\e Y").", ".date("H:i"); ?>.</p>
		</header>
		<nav id="menu">
			<h3>Temas</h3>
			<ul>
				<li>Tecnologia</li>
				<li>Geografia</li>
				<li>História</li>
				<li>Política</li>
				<li>Pessoal</li>
			</ul>
			<h3>Gêneros</h3>
			<ul>
				<li>Projetos</li>
				<li>Artigos</li>
				<li>Anúncios</li>
			</ul>
			<h3>Outros</h3>
			<ul>
				<li>Sobre mim</li>
				<li>Contato</li>
			</ul>
		</nav>
		<main>
			<h1>Boas-vindas!</h1>
			<p id="introducao">Bem-vindo, usuário. Este é o meu espaço digital para apresentar projetos, publicar ideias, compartilhar interesses e imaginar como seria o mundo se fosse diferente. Escrevo e reflito sobre certos temas, como tecnologia da informação, geografia, história e política, além de obras e relatos pessoais. Use o menu ao lado para navegar pelo <i>website</i>.</p>
		</main>
		<footer id="rodape">
			<p>&copy; <?php echo date("Y"); ?> Vinícius Lima.</p>
		</footer>
	</div>
</body>
</html>