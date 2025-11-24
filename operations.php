<?php
require_once 'database.php';

class EmpleadoOperations {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Crear nuevo empleado
    public function crearEmpleado($datos) {
        $conn = $this->db->getConnection();
        
        $nombre = $this->db->sanitize($datos['nombre']);
        $email = $this->db->sanitize($datos['email']);
        $telefono = $this->db->sanitize($datos['telefono']);
        $departamento = $this->db->sanitize($datos['departamento']);
        $salario = $this->db->sanitize($datos['salario']);
        $fecha_contratacion = $this->db->sanitize($datos['fecha_contratacion']);
        
        $sql = "INSERT INTO empleados (nombre, email, telefono, departamento, salario, fecha_contratacion) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssds", $nombre, $email, $telefono, $departamento, $salario, $fecha_contratacion);
        
        if ($stmt->execute()) {
            return ["success" => true, "message" => "Empleado creado exitosamente", "id" => $stmt->insert_id];
        } else {
            return ["success" => false, "message" => "Error al crear empleado: " . $stmt->error];
        }
    }
    
    // Leer empleados
    public function leerEmpleados($filtro = "") {
        $conn = $this->db->getConnection();
        
        if (!empty($filtro)) {
            $filtro = $this->db->sanitize($filtro);
            $sql = "SELECT * FROM empleados WHERE 
                    nombre LIKE ? OR 
                    email LIKE ? OR 
                    departamento LIKE ? OR 
                    telefono LIKE ?
                    ORDER BY fecha_creacion DESC";
            $stmt = $conn->prepare($sql);
            $param = "%$filtro%";
            $stmt->bind_param("ssss", $param, $param, $param, $param);
        } else {
            $sql = "SELECT * FROM empleados ORDER BY fecha_creacion DESC";
            $stmt = $conn->prepare($sql);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $empleados = [];
        while ($row = $result->fetch_assoc()) {
            $empleados[] = $row;
        }
        
        return $empleados;
    }
    
    // Obtener empleado por ID
    public function obtenerEmpleado($id) {
        $conn = $this->db->getConnection();
        $id = $this->db->sanitize($id);
        
        $sql = "SELECT * FROM empleados WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Actualizar empleado
    public function actualizarEmpleado($id, $datos) {
        $conn = $this->db->getConnection();
        
        $nombre = $this->db->sanitize($datos['nombre']);
        $email = $this->db->sanitize($datos['email']);
        $telefono = $this->db->sanitize($datos['telefono']);
        $departamento = $this->db->sanitize($datos['departamento']);
        $salario = $this->db->sanitize($datos['salario']);
        $fecha_contratacion = $this->db->sanitize($datos['fecha_contratacion']);
        
        $sql = "UPDATE empleados SET 
                nombre = ?, email = ?, telefono = ?, departamento = ?, 
                salario = ?, fecha_contratacion = ? 
                WHERE id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssdsi", $nombre, $email, $telefono, $departamento, $salario, $fecha_contratacion, $id);
        
        if ($stmt->execute()) {
            return ["success" => true, "message" => "Empleado actualizado exitosamente"];
        } else {
            return ["success" => false, "message" => "Error al actualizar empleado: " . $stmt->error];
        }
    }
    
    // Eliminar empleado
    public function eliminarEmpleado($id) {
        $conn = $this->db->getConnection();
        $id = $this->db->sanitize($id);
        
        $sql = "DELETE FROM empleados WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return ["success" => true, "message" => "Empleado eliminado exitosamente"];
        } else {
            return ["success" => false, "message" => "Error al eliminar empleado: " . $stmt->error];
        }
    }
}

// Manejar las solicitudes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $operations = new EmpleadoOperations();
    $action = $_POST['action'] ?? '';
    
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'crear':
            echo json_encode($operations->crearEmpleado($_POST));
            break;
            
        case 'actualizar':
            echo json_encode($operations->actualizarEmpleado($_POST['id'], $_POST));
            break;
            
        case 'eliminar':
            echo json_encode($operations->eliminarEmpleado($_POST['id']));
            break;
            
        case 'obtener':
            echo json_encode($operations->obtenerEmpleado($_POST['id']));
            break;
            
        case 'listar':
            $filtro = $_POST['filtro'] ?? '';
            echo json_encode($operations->leerEmpleados($filtro));
            break;
            
        default:
            echo json_encode(["success" => false, "message" => "Acción no válida"]);
    }
}
?>