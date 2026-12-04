<?php 
    class Ristorante {
        private $id;
        private $nome;
        private $citta;
        private $via;
        private $civico;

        public function __construct($id, $nome, $citta, $via, $civico) {
            $this->id = $id;
            $this->nome = $nome;
            $this->citta = $citta;
            $this->via = $via;
            $this->civico = $civico;
        }

        public function getId() {
            return $this->id;
        }

        public function getNome() {
            return $this->nome;
        }

        public function getCitta() {
            return $this->citta;
        }

        public function getVia() {
            return $this->via;
        }

        public function getCivico() {
            return $this->civico;
        }

        public static function mapRistoranti($arrayAssocRistoranti) {
            $ristoranti = [];
            foreach($arrayAssocRistoranti as $ristorante) {
                $ristoranti[] = new Ristorante(
                    $ristorante['id'],
                    $ristorante['nome'],
                    $ristorante['citta'],
                    $ristorante['via'],
                    $ristorante['civico']
                );
            }
            return $ristoranti;
        }
    }
?>