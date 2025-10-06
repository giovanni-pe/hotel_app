<?php
namespace Infrastructure\Repository\Base;

use mysqli_stmt;
use Pdo\Mysql;
use RuntimeException;

final class RepositoryException extends RuntimeException {
    public static function prepare(Mysql $db): self      { return new self('Prepare failed: ' . $db->error); }
    public static function bind(mysqli_stmt $st): self    { return new self('bind_param failed: ' . $st->error); }
    public static function execute(mysqli_stmt $st): self { return new self('execute failed: ' . $st->error); }
    public static function result(mysqli_stmt $st): self  { return new self('get_result failed: ' . $st->error); }
}