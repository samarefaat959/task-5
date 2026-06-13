<?php

include_once "../controller/AirlineController.php";
include_once "../controller/EmployeeController.php";
include_once "../controller/AircraftController.php";
include_once "../controller/RouteController.php";
include_once "../controller/TransactionController.php";

if($_SERVER['REQUEST_METHOD'] == "GET")
{

    if(isset($_GET['id']))
    {
        getAirlineById($_GET['id']);
    }

    elseif(isset($_GET['name']))
    {
        getAirlineByName($_GET['name']);
    }

    elseif(isset($_GET['employee_name']))
    {
        getEmployeeByName($_GET['employee_name']);
    }

    elseif(isset($_GET['aircraft']))
    {
    getAllAircraft();
    }
    elseif(isset($_GET['route']))
    {
    getAllRoutes();
    }
    elseif(isset($_GET['summary']))
{
    transactionSummary();
}
    elseif(isset($_GET['transaction']))
    {
    getAllTransactions();
    }

    elseif(isset($_GET['transaction']))
    {
    createTransaction();
    }

    else
    {
        getAllAirlines();
    }

}

elseif($_SERVER['REQUEST_METHOD'] == "POST")
{

    if(isset($_GET['employee']))
    {
        createEmployee();
    }

    elseif(isset($_GET['aircraft']))
    {
        createAircraft();
    }

    elseif(isset($_GET['route']))
    {
    createRoute();
    }
    elseif(isset($_GET['assign_route']))
{
    assignRoute();
}
elseif(isset($_GET['transaction']))
{
    createTransaction();
}
    else
    {
        createAirline();
    }

}

elseif($_SERVER['REQUEST_METHOD'] == "PATCH")
{

    if(isset($_GET['id']))
    {
        updateAirline($_GET['id']);
    }

}

elseif($_SERVER['REQUEST_METHOD'] == "DELETE")
{

    if(isset($_GET['id']))
    {
        deleteAirline($_GET['id']);
    }

}