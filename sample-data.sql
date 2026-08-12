-- =====================================================
-- AgriCommerce Sample Data
-- For development and testing purposes
-- =====================================================

USE `agri_commerce`;

-- -----------------------------------------------------
-- Insert categories
-- -----------------------------------------------------
INSERT INTO `categories` (`name`, `slug`, `description`, `icon`, `sort_order`) VALUES
('Vegetables', 'vegetables', 'Fresh seasonal vegetables', 'bi-carrot', 1),
('Fruits', 'fruits', 'Organic and seasonal fruits', 'bi-apple', 2),
('Grains & Cereals', 'grains-cereals', 'Whole grains and cereals', 'bi-wheat', 3),
('Dairy & Eggs', 'dairy-eggs', 'Milk products and eggs', 'bi-egg-fried', 4),
('Herbs & Spices', 'herbs-spices', 'Fresh herbs and spices', 'bi-leaf', 5),
('Flowers', 'flowers', 'Fresh flowers and plants', 'bi-flower-tulip', 6),
('Organic Products', 'organic', 'Certified organic products', 'bi-seedling', 7),
('Processed Foods', 'processed-foods', 'Farm processed foods', 'bi-mortar-pestle', 8);

-- -----------------------------------------------------
-- Insert admin user (password: Admin@123)
-- -----------------------------------------------------
INSERT INTO `users` (`email`, `password`, `first_name`, `last_name`, `phone`, `user_type`, `email_verified`, `is_active`) VALUES
('admin@agricommerce.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', '9876543210', 'admin', 1, 1);

-- -----------------------------------------------------
-- Insert sample buyers
-- -----------------------------------------------------
INSERT INTO `users` (`email`, `password`, `first_name`, `last_name`, `phone`, `address`, `city`, `state`, `pincode`, `user_type`, `email_verified`) VALUES
('rajesh.sharma@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rajesh', 'Sharma', '9876543211', '123 Green Avenue', 'Mumbai', 'Maharashtra', '400001', 'buyer', 1),
('priya.patel@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Priya', 'Patel', '9876543212', '456 Blue Street', 'Delhi', 'Delhi', '110001', 'buyer', 1),
('amit.kumar@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Amit', 'Kumar', '9876543213', '789 Red Road', 'Bangalore', 'Karnataka', '560001', 'buyer', 1);

-- -----------------------------------------------------
-- Insert sample farmers
-- -----------------------------------------------------
INSERT INTO `users` (`email`, `password`, `first_name`, `last_name`, `phone`, `user_type`, `email_verified`) VALUES
('rajesh.kumar@farm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rajesh', 'Kumar', '9876543221', 'farmer', 1),
('gurpreet.singh@farm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Gurpreet', 'Singh', '9876543222', 'farmer', 1),
('anand.gupta@farm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Anand', 'Gupta', '9876543223', 'farmer', 1),
('lakshmi.reddy@farm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lakshmi', 'Reddy', '9876543224', 'farmer', 1),
('mohammad.ansari@farm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mohammad', 'Ansari', '9876543225', 'farmer', 1);

-- Farmer profiles
INSERT INTO `farmers` (`user_id`, `farm_name`, `farm_address`, `farm_city`, `farm_state`, `farm_pincode`, `farm_size`, `farm_type`, `description`, `certifications`, `verification_status`, `bank_account`, `ifsc_code`, `upi_id`) VALUES
(2, 'Green Valley Farm', 'Village: Green Valley, Taluka: Pune', 'Pune', 'Maharashtra', '411001', 15.5, 'Mixed Farming', 'Family-owned organic farm since 2010. Specializes in vegetables and fruits.', '["Organic India", "FSSAI"]', 'verified', '123456789012', 'SBIN0001234', 'greenvalley@okhdfcbank'),
(3, 'Punjab Agro Farms', 'Village: Jandiala, Dist: Amritsar', 'Amritsar', 'Punjab', '143001', 25.0, 'Grains', 'Third-generation wheat and rice farmers. Known for premium basmati.', '["APEDA"]', 'verified', '123456789013', 'PUNB0123456', 'punjabagro@okicici'),
(4, 'Happy Cow Dairy', '123 Dairy Road, Anand', 'Anand', 'Gujarat', '388001', 8.0, 'Dairy', 'A2 organic milk and dairy products. Happy cows, happy milk!', '["Organic India"]', 'verified', '123456789014', 'BARB0ANAND', 'happycow@ybl'),
(5, 'Spice Valley', '456 Chilli Farms, Guntur', 'Guntur', 'Andhra Pradesh', '522001', 12.0, 'Spices', 'Premium red chilies, turmeric, and spices.', NULL, 'pending', '123456789015', 'ANDB0005678', 'spicevalley@okaxis'),
(6, 'Organic Orchard', '789 Apple Road, Kullu', 'Kullu', 'Himachal Pradesh', '175101', 10.0, 'Fruits', 'Premium apple orchard at 5000ft altitude.', '["GlobalG.A.P."]', 'verified', '123456789016', 'HPSC0006789', 'organicorchard@paytm');

-- -----------------------------------------------------
-- Insert sample products
-- -----------------------------------------------------
INSERT INTO `products` (`farmer_id`, `category_id`, `name`, `slug`, `description`, `price`, `unit`, `stock_quantity`, `organic`, `is_featured`, `images`, `harvest_date`, `expiry_date`) VALUES
(1, 1, 'Organic Tomatoes', 'organic-tomatoes', 'Fresh, juicy organic tomatoes harvested this morning. Perfect for salads and cooking.', 80.00, 'kg', 150.00, 1, 1, '["https://images.unsplash.com/photo-1540420773420-3366772f4999"]', '2024-01-15', '2024-01-22'),
(1, 1, 'Green Capsicum', 'green-capsicum', 'Crisp green capsicum, freshly picked. Rich in vitamins.', 60.00, 'kg', 80.00, 1, 0, '["https://images.unsplash.com/photo-1563565375-f3fdfdbefa83"]', '2024-01-14', '2024-01-21'),
(1, 1, 'Fresh Potatoes', 'fresh-potatoes', 'Freshly dug potatoes from our organic farm. Good for all curries.', 40.00, 'kg', 200.00, 1, 0, '["https://images.unsplash.com/photo-1563636619-e9143da7973b"]', '2024-01-10', '2024-02-10'),
(2, 3, 'Basmati Rice', 'basmati-rice', 'Premium aged basmati rice from Punjab. Long grain, aromatic.', 150.00, 'kg', 500.00, 0, 1, '["https://images.unsplash.com/photo-1518834103327-0d0b5c8b7d5c"]', '2023-12-01', '2025-12-01'),
(2, 3, 'Whole Wheat Flour', 'whole-wheat-flour', 'Stone-ground whole wheat flour, no additives.', 55.00, 'kg', 300.00, 0, 0, '["https://images.unsplash.com/photo-1556909114-44e3e70034e2"]', '2024-01-05', '2024-04-05'),
(3, 4, 'A2 Organic Milk', 'a2-organic-milk', 'Pure A2 cow milk, unadulterated. Delivered fresh daily.', 60.00, 'liter', 50.00, 1, 1, '["https://images.unsplash.com/photo-1586201375761-83865001e31c"]', '2024-01-16', '2024-01-17'),
(3, 4, 'Country Eggs', 'country-eggs', 'Free-range country eggs from happy hens.', 8.00, 'piece', 300.00, 0, 1, '["https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f"]', '2024-01-15', '2024-01-22'),
(4, 5, 'Guntur Red Chillies', 'guntur-red-chillies', 'Spicy, vibrant red chillies from Guntur.', 120.00, 'kg', 75.00, 0, 0, '["https://images.unsplash.com/photo-1604975701500-3bf2d2063e36"]', '2024-01-01', '2024-06-01'),
(4, 5, 'Turmeric Powder', 'turmeric-powder', 'Pure turmeric powder, no additives.', 80.00, 'kg', 100.00, 1, 0, '["https://images.unsplash.com/photo-1615485500834-bc10199a7c5a"]', '2024-01-01', '2025-01-01'),
(5, 2, 'Kashmir Apples', 'kashmir-apples', 'Premium Royal Delicious apples from high-altitude orchards.', 120.00, 'kg', 200.00, 1, 1, '["https://images.unsplash.com/photo-1568702846914-96b305d2aaeb"]', '2023-12-20', '2024-02-20');

-- -----------------------------------------------------
-- Insert sample orders
-- -----------------------------------------------------
INSERT INTO `orders` (`order_number`, `user_id`, `total_amount`, `discount_amount`, `shipping_amount`, `tax_amount`, `final_amount`, `shipping_address`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_phone`, `payment_method`, `payment_status`, `order_status`, `created_at`) VALUES
('ORD-20240112-001', 1, 460.00, 0.00, 50.00, 23.00, 533.00, '123 Green Avenue', 'Mumbai', 'Maharashtra', '400001', '9876543211', 'cod', 'pending', 'confirmed', '2024-01-12 10:30:00'),
('ORD-20240111-002', 2, 300.00, 0.00, 50.00, 15.00, 365.00, '456 Blue Street', 'Delhi', 'Delhi', '110001', '9876543212', 'upi', 'paid', 'delivered', '2024-01-11 14:45:00'),
('ORD-20240110-003', 3, 560.00, 0.00, 0.00, 28.00, 588.00, '789 Red Road', 'Bangalore', 'Karnataka', '560001', '9876543213', 'online', 'paid', 'shipped', '2024-01-10 09:15:00');

-- -----------------------------------------------------
-- Insert order items
-- -----------------------------------------------------
INSERT INTO `order_items` (`order_id`, `product_id`, `farmer_id`, `quantity`, `unit_price`, `subtotal`, `farmer_status`) VALUES
(1, 1, 1, 2.00, 80.00, 160.00, 'dispatched'),
(1, 10, 5, 1.00, 120.00, 120.00, 'dispatched'),
(1, 6, 3, 3.00, 60.00, 180.00, 'accepted'),
(2, 6, 3, 5.00, 60.00, 300.00, 'delivered'),
(3, 2, 1, 3.00, 40.00, 120.00, 'dispatched'),
(3, 4, 2, 2.00, 150.00, 300.00, 'accepted'),
(3, 7, 3, 12.00, 8.00, 96.00, 'accepted'),
(3, 1, 1, 1.00, 80.00, 80.00, 'dispatched');

-- -----------------------------------------------------
-- Insert sample reviews
-- -----------------------------------------------------
INSERT INTO `reviews` (`user_id`, `product_id`, `farmer_id`, `order_id`, `rating`, `title`, `comment`, `is_verified_purchase`, `created_at`) VALUES
(1, 6, 3, 2, 5, 'Excellent quality', 'The milk is so fresh and creamy! Will definitely order again.', 1, '2024-01-12 11:30:00'),
(2, 1, 1, 2, 4, 'Good tomatoes', 'Fresh and organic. Slightly expensive though.', 1, '2024-01-11 15:30:00'),
(3, 4, 2, 3, 5, 'Best basmati rice', 'Aromatic and long grains. Worth the price.', 1, '2024-01-10 16:00:00');

-- -----------------------------------------------------
-- Insert sample cart items (for buyer 1)
-- -----------------------------------------------------
INSERT INTO `cart` (`user_id`, `product_id`, `quantity`) VALUES
(1, 1, 2.00),
(1, 10, 1.00);

-- -----------------------------------------------------
-- Insert sample wishlist (for buyer 2)
-- -----------------------------------------------------
INSERT INTO `wishlist` (`user_id`, `product_id`) VALUES
(2, 4),
(2, 6);

-- -----------------------------------------------------
-- Insert sample notifications
-- -----------------------------------------------------
INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `link`, `is_read`) VALUES
(1, 'order', 'Order Confirmed', 'Your order #ORD-20240112-001 has been confirmed.', 'orders.php?id=1', 0),
(2, 'order', 'Order Delivered', 'Your order #ORD-20240111-002 has been delivered. Rate your experience!', 'orders.php?id=2', 1),
(3, 'order', 'Order Shipped', 'Your order #ORD-20240110-003 has been shipped. Track your delivery.', 'orders.php?id=3', 0),
(2, 'system', 'Farmer Verified', 'Farmer Anand Gupta from Happy Cow Dairy has been verified.', 'farmers.php?id=3', 1);