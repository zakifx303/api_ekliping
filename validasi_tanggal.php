<?php
function tanggalValid($tanggal) {
    if (!is_string($tanggal) || !preg_match('/^[1-9]\d{3}-\d{2}-\d{2}$/D', $tanggal)) {
        return false;
    }

    $tanggalObjek = DateTime::createFromFormat('!Y-m-d', $tanggal);
    $kesalahan = DateTime::getLastErrors();

    return $tanggalObjek !== false
        && ($kesalahan === false || ($kesalahan['warning_count'] === 0 && $kesalahan['error_count'] === 0))
        && $tanggalObjek->format('Y-m-d') === $tanggal;
}
?>
