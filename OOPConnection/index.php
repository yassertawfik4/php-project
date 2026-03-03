<?php
// SINGLETON DESIGN 
class DB
{
    protected  $dbType;
    protected  $dbName;
    protected  $host;
    protected  $userName;
    protected  $password;
    protected  $connection;
    private static $instance = null;
    private function __construct($dbType, $dbName, $host, $password, $userName)
    {
        $this->dbName = $dbName;
        $this->dbType = $dbType;
        $this->host = $host;
        $this->password = $password;
        $this->userName = $userName;
        $this->connection = new PDO("$this->dbType:host=$this->host;dbname=$this->dbName", $this->userName, $this->password);
    }
    public static function getInstance($dbType = "mysql", $dbName = "iti_os_46_2026", $host = "localhost", $password = "", $userName = "root")
    {
        if (self::$instance === null) {
            self::$instance = new DB($dbType, $dbName, $host, $password, $userName);
        }
        return self::$instance;
    }

    private function __clone() {}

    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }

    function index($table)
    {
        try {
            $query = "select * from $table";

            $sqlQuery = $this->connection->prepare($query);


            $sqlQuery->execute();
            $result = $sqlQuery->fetchAll(PDO::FETCH_ASSOC);

            if ($result) {
                return $result;
            } else {
                echo "Empty Data";
            }
        } catch (PDOException $e) {
            $e->getMessage();
        }
    }
    function show($table, $id)
    {
        try {
            $query = "select * from $table where id=:id";
            $sqlQuery = $this->connection->prepare($query);
            $sqlQuery->execute([
                ':id' => $id
            ]);
            $result = $sqlQuery->fetchAll(PDO::FETCH_ASSOC);

            if ($result) {
                return $result;
            } else {
                echo "Empty Data";
            }
        } catch (PDOException $e) {
            $e->getMessage();
        }
    }
    function delete($table, $id)
    {
        try {
            $query = "delete from $table where id=:id";
            $sqlQuery = $this->connection->prepare($query);
            $result = $sqlQuery->execute([
                ':id' => $id
            ]);


            if ($result) {
                return "deleted successfully";
            } else {
                echo "check your data";
            }
        } catch (PDOException $e) {
            $e->getMessage();
        }
    }


    function create($table, $data)
    {
        try {
            $dataKeys = array_keys($data);  
            $dataKeysString = implode(',', $dataKeys); // name,email,password

            // Create placeholders for parameterized query
            $placeholders = array_map(function ($key) {
                return ':' . $key;
            }, $dataKeys);
            $placeholdersString = implode(',', $placeholders); // :name,:email,:password

            $query = "insert into $table ($dataKeysString) values($placeholdersString)";

            $sqlQuery = $this->connection->prepare($query);

            $bindParams = [];
            foreach ($data as $key => $value) {
                $bindParams[':' . $key] = $value;
            }

            $result = $sqlQuery->execute($bindParams);

            if ($result) {
                return "Record inserted successfully";
            } else {
                return "Failed to insert record";
            }
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    function update($table, $data, $id)
    {
        try {
            $updateData = array_filter($data, function ($key) {
                return $key !== 'id';
            }, ARRAY_FILTER_USE_KEY);

            if (empty($updateData)) {
                return "No data to update";
            }
            $setClauses = array_map(function ($key) {
                return "$key = :$key";
            }, array_keys($updateData));
            $setString = implode(', ', $setClauses); 

            $query = "update $table set $setString where id = :id";

            $sqlQuery = $this->connection->prepare($query);

            $bindParams = [];
            foreach ($updateData as $key => $value) {
                $bindParams[':' . $key] = $value;
            }
            $bindParams[':id'] = $id;

            $result = $sqlQuery->execute($bindParams);

            if ($result) {
                return "Record updated successfully";
            } else {
                return "Failed to update record";
            }
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }
}

$database = DB::getInstance(
    dbType: "mysql",
    userName: "root",
    password: "",
    dbName: "iti_os_46_2026",
    host: "localhost"
);