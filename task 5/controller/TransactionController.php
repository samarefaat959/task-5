<?php

include_once "../connection.php";
include_once "../helper/response.php";

function getAllTransactions()
{
    global $conn;

    try{

        $stmt = $conn->prepare(
            "SELECT * FROM transaction"
        );

        $stmt->execute();

        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        response(
            200,
            "Transactions Retrieved Successfully",
            $transactions
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function transactionSummary()
{
    global $conn;

    try{

        $stmt = $conn->prepare(
            "SELECT
            type,
            SUM(amount) as total_amount
            FROM transaction
            GROUP BY type"
        );

        $stmt->execute();

        $summary = $stmt->fetchAll(PDO::FETCH_ASSOC);

        response(
            200,
            "Summary Retrieved Successfully",
            $summary
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function createTransaction()
{
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    try{

        $conn->beginTransaction();

        $stmt = $conn->prepare(
            "INSERT INTO transaction
            (type,amount,description,date,airline_id)
            VALUES(?,?,?,?,?)"
        );

        $stmt->execute([
            $data['type'],
            $data['amount'],
            $data['description'],
            $data['date'],
            $data['airline_id']
        ]);

        if($data['type'] == 'buy')
        {
            $update = $conn->prepare(
                "UPDATE airlines
                 SET balance = balance - ?
                 WHERE airline_id = ?"
            );

            $update->execute([
                $data['amount'],
                $data['airline_id']
            ]);
        }

        else
        {
            $update = $conn->prepare(
                "UPDATE airlines
                 SET balance = balance + ?
                 WHERE airline_id = ?"
            );

            $update->execute([
                $data['amount'],
                $data['airline_id']
            ]);
        }

        $conn->commit();

        response(
            200,
            "Transaction Created Successfully"
        );

    }catch(PDOException $e){

        $conn->rollBack();

        response(
            500,
            $e->getMessage()
        );

    }
}