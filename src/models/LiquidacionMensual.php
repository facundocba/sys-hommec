<?php

class LiquidacionMensual
{
    private $db;
    private $table = 'liquidaciones_mensuales';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener liquidaciones por período con datos relacionados
     */
    public function getByPeriodo($periodo, $filters = [])
    {
        $query = "SELECT
                    lm.*,
                    lm.tipo_prestacion_nombre as prestacion_nombre,
                    prof.especialidad
                  FROM {$this->table} lm
                  LEFT JOIN profesionales prof ON lm.id_profesional = prof.id
                  WHERE lm.periodo = ?";

        $params = [$periodo];

        if (!empty($filters['profesional'])) {
            $query .= " AND lm.id_profesional = ?";
            $params[] = $filters['profesional'];
        }

        if (!empty($filters['empresa'])) {
            $query .= " AND lm.id_empresa = ?";
            $params[] = $filters['empresa'];
        }

        if (!empty($filters['search'])) {
            $query .= " AND (lm.paciente_nombre LIKE ? OR lm.profesional_nombre LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $query .= " ORDER BY lm.profesional_nombre, lm.paciente_nombre";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Obtener resumen agrupado por profesional para un período
     */
    public function getResumenByPeriodo($periodo, $filters = [])
    {
        $query = "SELECT
                    lm.id_profesional as profesional_id,
                    lm.profesional_nombre,
                    prof.especialidad,
                    COUNT(lm.id) as total_prestaciones,
                    SUM(lm.sesiones_esperadas) as total_sesiones_esperadas,
                    SUM(lm.sesiones_realizadas) as total_sesiones_realizadas,
                    SUM(lm.total_profesional) as total_profesional,
                    SUM(lm.total_empresa) as total_empresa
                  FROM {$this->table} lm
                  LEFT JOIN profesionales prof ON lm.id_profesional = prof.id
                  WHERE lm.periodo = ?";

        $params = [$periodo];

        if (!empty($filters['profesional'])) {
            $query .= " AND lm.id_profesional = ?";
            $params[] = $filters['profesional'];
        }

        if (!empty($filters['search'])) {
            $query .= " AND lm.profesional_nombre LIKE ?";
            $params[] = '%' . $filters['search'] . '%';
        }

        $query .= " GROUP BY lm.id_profesional, lm.profesional_nombre, prof.especialidad
                     ORDER BY lm.profesional_nombre";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Obtener detalle de liquidaciones de un profesional en un período
     */
    public function getDetalleByProfesionalPeriodo($profesionalId, $periodo)
    {
        $query = "SELECT
                    lm.*,
                    lm.tipo_prestacion_nombre as prestacion_nombre
                  FROM {$this->table} lm
                  WHERE lm.id_profesional = ? AND lm.periodo = ?
                  ORDER BY lm.paciente_nombre";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$profesionalId, $periodo]);

        return $stmt->fetchAll();
    }

    /**
     * Obtener períodos disponibles (para filtro)
     */
    public function getPeriodosDisponibles()
    {
        $query = "SELECT DISTINCT periodo FROM {$this->table} ORDER BY periodo DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    /**
     * Guardar o actualizar liquidación (upsert)
     */
    public function save($data)
    {
        $query = "INSERT INTO {$this->table}
                  (id_prestacion_paciente, periodo,
                   id_paciente, id_profesional, id_empresa,
                   paciente_nombre, profesional_nombre, empresa_nombre, tipo_prestacion_nombre,
                   sesiones_esperadas, sesiones_realizadas,
                   valor_profesional, valor_empresa, total_profesional, total_empresa, observaciones)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                  ON DUPLICATE KEY UPDATE
                    id_paciente = VALUES(id_paciente),
                    id_profesional = VALUES(id_profesional),
                    id_empresa = VALUES(id_empresa),
                    paciente_nombre = VALUES(paciente_nombre),
                    profesional_nombre = VALUES(profesional_nombre),
                    empresa_nombre = VALUES(empresa_nombre),
                    tipo_prestacion_nombre = VALUES(tipo_prestacion_nombre),
                    sesiones_esperadas = VALUES(sesiones_esperadas),
                    sesiones_realizadas = VALUES(sesiones_realizadas),
                    valor_profesional = VALUES(valor_profesional),
                    valor_empresa = VALUES(valor_empresa),
                    total_profesional = VALUES(total_profesional),
                    total_empresa = VALUES(total_empresa),
                    observaciones = VALUES(observaciones)";

        $totalProf = floatval($data['sesiones_realizadas']) * floatval($data['valor_profesional']);
        $totalEmp = floatval($data['sesiones_realizadas']) * floatval($data['valor_empresa']);

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            $data['id_prestacion_paciente'],
            $data['periodo'],
            $data['id_paciente'] ?? null,
            $data['id_profesional'] ?? null,
            $data['id_empresa'] ?? null,
            $data['paciente_nombre'] ?? null,
            $data['profesional_nombre'] ?? null,
            $data['empresa_nombre'] ?? null,
            $data['tipo_prestacion_nombre'] ?? null,
            $data['sesiones_esperadas'],
            $data['sesiones_realizadas'],
            $data['valor_profesional'],
            $data['valor_empresa'],
            $totalProf,
            $totalEmp,
            $data['observaciones'] ?? null
        ]);
    }

    /**
     * Guardar múltiples liquidaciones en una transacción
     */
    public function saveBatch($items)
    {
        $this->db->beginTransaction();

        try {
            foreach ($items as $data) {
                $this->save($data);
            }
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("LiquidacionMensual::saveBatch error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener totales de un período
     */
    public function getTotalesByPeriodo($periodo)
    {
        $query = "SELECT
                    COUNT(DISTINCT lm.id_profesional) as total_profesionales,
                    COUNT(lm.id) as total_prestaciones,
                    SUM(lm.sesiones_esperadas) as total_sesiones_esperadas,
                    SUM(lm.sesiones_realizadas) as total_sesiones_realizadas,
                    SUM(lm.total_profesional) as total_profesional,
                    SUM(lm.total_empresa) as total_empresa
                  FROM {$this->table} lm
                  WHERE lm.periodo = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$periodo]);

        return $stmt->fetch();
    }

    /**
     * Verificar si ya existe liquidación para un período
     */
    public function existePeriodo($periodo)
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE periodo = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$periodo]);
        $row = $stmt->fetch();

        return (int)$row['total'] > 0;
    }

    /**
     * Eliminar liquidación por ID
     */
    public function delete($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([$id]);
    }

    public function updateValor($idPrestacionPaciente, $periodo, $campo, $valor)
    {
        $totales = ['valor_profesional' => 'total_profesional', 'valor_empresa' => 'total_empresa'];
        if (!isset($totales[$campo])) {
            return false;
        }

        $query = "UPDATE {$this->table} SET {$campo} = ?, {$totales[$campo]} = sesiones_realizadas * ?
                  WHERE id_prestacion_paciente = ? AND periodo = ?";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([$valor, $valor, intval($idPrestacionPaciente), $periodo]);
    }

    /**
     * Obtener liquidación por prestación y período
     */
    public function getByPrestacionPeriodo($idPrestacionPaciente, $periodo)
    {
        $query = "SELECT * FROM {$this->table}
                  WHERE id_prestacion_paciente = ? AND periodo = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$idPrestacionPaciente, $periodo]);

        return $stmt->fetch();
    }
}
