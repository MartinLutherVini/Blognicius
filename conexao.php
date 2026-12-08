<?php
	date_default_timezone_set("America/Sao_Paulo");

	try {
		$banco = new PDO("mysql:host=localhost;dbname=blognicius", "root", "");
		$banco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	} catch (PDOException $e) {
		die("Falha ao conectar-se ao banco de dados: ".$e->getMessage());
	}

	function numeroParaMes($numero = 1) {
		$meses = ["janeiro", "fevereiro", "março", "abril", "maio", "junho", "julho", "agosto", "setembro", "outubro", "novembro", "dezembro"];
		return $meses[$numero - 1] ?? "mercedônio";
	}

	function numeroParaDia($numero = 1) {
		$dias = ["domingo", "segunda-feira", "terça-feira", "quarta-feira", "quinta-feira", "sexta-feira", "sábado"];
		return $dias[$numero - 1] ?? "sétima-feira";
	}