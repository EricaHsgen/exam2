<?php

    function selectAllProducts(){
        return "SELECT * FROM products";
    }

    function selectCustomerData(){
        return "SELECT first_name, last_name, order_count, total_spent FROM customers JOIN customer_totals ON customers.id = customer_totals.customer_id";
    }
?>