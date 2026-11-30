<?php
function verificaradm($pdo, $idUser){
    $sql = ('select adm from user where id_user = :id');
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $idUser
    ]);
    $result = $stmt->fetch();
    if(!$result || (int) $result['adm'] !== 1){
        echo '<script>alert("Você não tem acesso a esta página"); window.location.href="../home.php";</script>';
        exit;
    }
}