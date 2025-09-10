<?php
/**
 * Connect MySQL with PDO class
 */
class db {
  
  private $dbhost = '43.229.134.24';
  private $dbuser = 'koratpao_users';
  private $dbpass = 'paodb2022**';
  private $dbname = 'koratpao_db';

  public function connect() {

    // https://www.php.net/manual/en/pdo.connections.php
    $prepare_conn_str = "mysql:host=$this->dbhost;dbname=$this->dbname;charset=utf8";
    $dbConn = new PDO( $prepare_conn_str, $this->dbuser, $this->dbpass );

    // https://www.php.net/manual/en/pdo.setattribute.php
    $dbConn->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

    // return the database connection back
    return $dbConn;
  }
}