## Task 2: Problem Solving (The Algorithm)

### Approach
To identify users with suspicious ordering patterns (at least two orders within less than 5 minutes) across a large dataset of 1 million rows, I implemented a solution using **SQL Window Functions**.

Instead of fetching all records into PHP memory—which would lead to a `Memory Exhaustion` error—I shifted the logic to the Database level. By using the `LAG()` function, I can efficiently compare the timestamp of the current row with the previous row for each specific user.

### SQL Implementation
I used `DB::select` in Laravel to execute the following optimized query:

```sql
SELECT user_id, COUNT(*) as suspicious_count
FROM (
    SELECT 
        user_id, 
        created_at,
        -- Access the timestamp of the previous order for the same user
        LAG(created_at) OVER (PARTITION BY user_id ORDER BY created_at) as prev_order_time
    FROM orders
) as subquery
-- Filter records where the gap between orders is less than 300 seconds (5 minutes)
WHERE prev_order_time IS NOT NULL 
  AND TIMESTAMPDIFF(SECOND, prev_order_time, created_at) < 300
GROUP BY user_id
HAVING suspicious_count > 0;
