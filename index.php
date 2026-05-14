<?php
	$idioma_origem = "en";
	$idioma_destino = "pt";
	
	$texto = "What an incredible milestone you've reached, a century of life's journey filled with cherished memories, laughter, and love. 
			As you celebrate this extraordinary day surrounded by family and friends, may the warmth of their presence bring you immense joy and gratitude. 
			Your wisdom, kindness, and resilience inspire us all, reminding us of the beauty and richness that come with a life well-lived. 
			Here's to the countless adventures and experiences that lie ahead, each moment a precious gift to treasure. 
			May your centennial year be brimming with happiness, health, and endless blessings. Cheers to 100 amazing years and to many more to come!";
	
	echo "Texto original: <b>$texto</b><br><br>";
	
	while (strpos($texto, ".") > 0){
		$frase = substr($texto,0,strpos($texto, ".")+1);
		echo "<b>Frase (".strlen($frase)."): $frase </b><br>";

		$texto = substr($texto,strpos($texto, ".")+1);	
		
		$url = "https://api.mymemory.translated.net/get?q=" . urlencode($frase) . "&langpair=" . $idioma_origem . "|" . $idioma_destino;

		$resposta = file_get_contents($url);
		
		$resposta_json = json_decode($resposta, true);
		echo "<br><br>";
		if ($resposta_json && $resposta_json['responseStatus'] == 200) {
			$traducao = $resposta_json['responseData']['translatedText'];
			echo "Texto original: " . $frase . "<br>";
			echo "Tradução: " . $traducao;
		} else {
			echo "Erro ao traduzir o texto.";
		}
		
		echo "<hr>";
	}
	if ($texto != ""){
		$url = "https://api.mymemory.translated.net/get?q=" . urlencode($frase) . "&langpair=" . $idioma_origem . "|" . $idioma_destino;

		$resposta = file_get_contents($url);
		$resposta_json = json_decode($resposta, true);

		if ($resposta_json && $resposta_json['responseStatus'] == 200) {
			$traducao = $resposta_json['responseData']['translatedText'];
			echo "Texto original: " . $frase . "<br>";
			echo "Tradução final: " . $traducao;
		} else {
			echo "Erro ao traduzir o texto.";
		}
	}


