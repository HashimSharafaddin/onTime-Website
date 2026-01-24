<?php
/**
 * Database Helper Functions
 * Provides prepared statement utilities
 */

require_once 'connection.php';

/**
 * Execute a prepared SELECT query
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Parameters for the query
 * @return mysqli_result|false Query result or false on failure
 */
function dbSelect($conn, $query, $params = array()) {
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params)) {
        $types = '';
        $values = array();
        
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
            $values[] = $param;
        }
        
        $stmt->bind_param($types, ...$values);
    }
    
    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }
    
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}

/**
 * Execute a prepared INSERT/UPDATE/DELETE query
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Parameters for the query
 * @return bool True on success, false on failure
 */
function dbExecute($conn, $query, $params = array()) {
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params)) {
        $types = '';
        $values = array();
        
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
            $values[] = $param;
        }
        
        $stmt->bind_param($types, ...$values);
    }
    
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

/**
 * Execute a prepared INSERT query and return the inserted ID
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Parameters for the query
 * @return int|false Inserted ID or false on failure
 */
function dbInsert($conn, $query, $params = array()) {
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params)) {
        $types = '';
        $values = array();
        
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
            $values[] = $param;
        }
        
        $stmt->bind_param($types, ...$values);
    }
    
    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }
    
    $insertId = $conn->insert_id;
    $stmt->close();
    return $insertId;
}

/**
 * Fetch a single row as associative array
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Parameters for the query
 * @return array|false Associative array or false on failure
 */
function dbFetchOne($conn, $query, $params = array()) {
    $result = dbSelect($conn, $query, $params);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return false;
}

/**
 * Fetch all rows as associative array
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Parameters for the query
 * @return array Array of associative arrays
 */
function dbFetchAll($conn, $query, $params = array()) {
    $result = dbSelect($conn, $query, $params);
    $rows = array();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Get count from query
 * @param mysqli $conn Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Parameters for the query
 * @return int Count value
 */
function dbCount($conn, $query, $params = array()) {
    $result = dbFetchOne($conn, $query, $params);
    if ($result) {
        return (int)array_values($result)[0];
    }
    return 0;
}

