SELECT 
    customer_id, 
    SUM(total_price) AS total_nilai_pesanan
FROM 
    orders
WHERE 
    YEAR(order_date) = 2025
GROUP BY 
    customer_id;
