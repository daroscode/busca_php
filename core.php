<?php
    $dbname = 'searchdb';
    $dbuser = 'root';
    $dbpass = '';
    $dbhost = 'localhost';
    $db = null;
    $query = '';
    $result = array();
    
    try {
        $db = new PDO("mysql:dbname=" . $dbname . ";host=" . $dbhost, $dbuser, $dbpass);
    } catch (PDOException $error) {
        die($error->getMessage());
    }
    
//Rotina de busca
if(isset($_POST['btnSearch']) && !empty($_POST['search'])){
    $search = htmlspecialchars($_POST['search']);
    
    $query = "
        SELECT 
            cidade.nome AS cidade_nome,
            estado.nome AS estado_nome, 
            estado.uf AS estado_uf 
        FROM 
            cidade 
        JOIN 
            estado ON cidade.estado = estado.id
        WHERE 
            (cidade.nome LIKE CONCAT('%{$search}%'))
            OR
            (estado.nome LIKE CONCAT('%{$search}%'))
        ";
    $query = $db->query($query);
    
    if ($query->rowCount() > 0){
        $result = $query->fetchAll();
    } else {
       $result = array([
        "cidade_nome" => "Nenhuma cidade encontrada",
        "estado_nome" => "",
        "estado_uf" => "Nenhum estado"
    ]); 
    }
    return $result;
} 
