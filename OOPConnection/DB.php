<?php
// SINGLETON DESIGN

class DB
{
    private static $instance = null;
    private $connection;
    private function __construct(
        $dbType = "mysql",
        $dbName = "iti_os_46_2026",
        $host = "localhost",
        $userName = "root",
        $password = ""
    ) {
        $this->connection = new PDO(
            "$dbType:host=$host;dbname=$dbName",
            $userName,
            $password
        );
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new DB();
        }
        return self::$instance;
    }
    private function __clone() {}
    public function index($table)
    {
        $stmt = $this->connection->prepare("SELECT * FROM $table");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function show($table, $id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM $table WHERE id=:id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public function create($table, $data)
    {
   
        unset($data['create']);

        $columns = implode(",", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));

        $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $this->connection->prepare($query);

        return $stmt->execute($data);
    }
    public function update($table, $data, $id)
    {
        $set = "";
        foreach ($data as $key => $value) {
            $set .= "$key=:$key,";
        }
        $set = rtrim($set, ",");
        $query = "UPDATE $table SET $set WHERE id=:id";
        $stmt = $this->connection->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($table, $id)
    {
        $stmt = $this->connection->prepare("DELETE FROM $table WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }
}