<?php
	date_default_timezone_set("America/Sao_Paulo");

	try {
		$banco = new PDO("mysql:host=localhost;dbname=blognicius", "root", "");
		$banco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	} catch (PDOException $e) {
		die("Falha ao conectar-se ao banco de dados: ".$e->getMessage());
	}

	function numeroParaMes($numero = 1) {
		switch ($numero) {
			case 1:
				return "janeiro";
			case 2:
				return "fevereiro";
			case 3:
				return "março";
			case 4:
				return "abril";
			case 5:
				return "maio";
			case 6:
				return "junho";
			case 7:
				return "julho";
			case 8:
				return "agosto";
			case 9:
				return "setembro";
			case 10:
				return "outubro";
			case 11:
				return "novembro";
			case 12:
				return "dezembro";
			default:
				return "mercedônio";
		}
	}

	function numeroParaDia($numero = 1) {
		switch ($numero) {
			case 1:
				return "domingo";
			case 2:
				return "segunda-feira";
			case 3:
				return "terça-feira";
			case 4:
				return "quarta-feira";
			case 5:
				return "quinta-feira";
			case 6:
				return "sexta-feira";
			case 7:
				return "sábado";
			default:
				return "sétima-feira";
		}
	}