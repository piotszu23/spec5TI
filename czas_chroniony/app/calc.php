<?php
require_once dirname(__FILE__).'/../config.php';

// KONTROLER strony kalkulatora

// W kontrolerze niczego nie wysyła się do klienta.
// Wysłaniem odpowiedzi zajmie się odpowiedni widok.
// Parametry do widoku przekazujemy przez zmienne.

//ochrona kontrolera - poniższy skrypt przerwie przetwarzanie w tym punkcie gdy użytkownik jest niezalogowany
include _ROOT_PATH.'/app/security/check.php';

//pobranie parametrów
function getParams(&$form){
	$form['s'] = isset($_REQUEST['s']) ? $_REQUEST['s'] : null;
	$form['v']= isset($_REQUEST['v']) ? $_REQUEST['v'] : null;	
}

//walidacja parametrów z przygotowaniem zmiennych dla widoku
function validate(&$form,&$messages){
	// sprawdzenie, czy parametry zostały przekazane
	if ( ! (isset($form['s']) && isset($form['v']))) {
		// sytuacja wystąpi kiedy np. kontroler zostanie wywołany bezpośrednio - nie z formularza
		// teraz zakładamy, ze nie jest to błąd. Po prostu nie wykonamy obliczeń
		return false;
	}

	// sprawdzenie, czy potrzebne wartości zostały przekazane
	if ( $form['s'] == "") {
		$messages [] = 'Nie podano liczby 1';
	}
	if ( $form['v'] == "") {
		$messages [] = 'Nie podano liczby 2';
	}

	//nie ma sensu walidować dalej gdy brak parametrów
	if (count ( $messages ) != 0) return false;
	
	// sprawdzenie, czy $x i $y są liczbami całkowitymi
	if (! is_numeric( $form['s'] )) {
		$messages [] = 'Pierwsza wartość nie jest liczbą całkowitą';
	}
	
	if (! is_numeric( $form['v'] )) {
		$messages [] = 'Druga wartość nie jest liczbą całkowitą';
	} else if (intval($form['v']) == 0) {
		$messages [] = 'Prędkość nie może wynosić 0';
	}	
	if (count ( $messages ) != 0) return false;
	else return true;
}

function process(&$form,&$messages,&$result){
	global $role;
	
	//konwersja parametrów na int
	$form['s'] = intval($form['s']);
	$form['v'] = intval($form['v']);
	
	//wykonanie operacji
	
		 
			if ($role == 'rajdowiec'){
				$result = $form['s']/ $form['v'];
			}else if ($role == 'kierowca' AND $form['v']<100){
				$result = $form['s'] / $form['v'];
			} else {
				$messages [] = 'Tylko rajdowiec może jechać więcej niż 100km/h!';
			}
	}


//definicja zmiennych kontrolera
$form = array();
$operation = null;
$result = null;
$messages = array();

//pobierz parametry i wykonaj zadanie jeśli wszystko w porządku
getParams($form);
if ( validate($form,$messages) ) { // gdy brak błędów
	process($form,$messages,$result);
}

// Wywołanie widoku z przekazaniem zmiennych
// - zainicjowane zmienne ($messages,$x,$y,$operation,$result)
//   będą dostępne w dołączonym skrypcie
include 'calc_view.php';