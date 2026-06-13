<?php

include_once "../connection.php";
include_once "../helper/response.php";

function getEmployeeByName($name)
{
    global $conn;

    try{

        $stmt = $conn->prepare(
            "SELECT * FROM employees
            WHERE name = ?"
        );

        $stmt->execute([$name]);

        $employee = $stmt->fetchAll(PDO::FETCH_ASSOC);

        response(
            200,
            "Employee Retrieved Successfully",
            $employee
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function createEmployee()
{
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    if(
        empty($data['name']) ||
        empty($data['birth_date']) ||
        empty($data['gender']) ||
        empty($data['position']) ||
        empty($data['airline_id'])
    ){
        response(
            422,
            "All Fields Are Required"
        );

        return;
    }

    try{

        $stmt = $conn->prepare(
            "INSERT INTO employees
            (name,birth_date,gender,position,airline_id)
            VALUES(?,?,?,?,?)"
        );

        $stmt->execute([
            $data['name'],
            $data['birth_date'],
            $data['gender'],
            $data['position'],
            $data['airline_id']
        ]);

        response(
            200,
            "Employee Created Successfully"
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}