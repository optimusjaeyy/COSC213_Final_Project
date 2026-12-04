--  DATA FOR users TABLE
INSERT INTO users (username, email, password, role) VALUES('ethan.smith', 'smith_ethan08@example.com', '$2y$12$mcbHJAeBtqk//LWFBeBAcOkmItpykpJRxrejScnMMDpEshN5ypP.K', 'admin');

INSERT INTO users (username, email, password, role) VALUES('oli_davis3', 'oliviad2003@example.com', '$2y$12$1jGj.nbJPftNL580RNL13ez/OBfnrCpcRWfKpnRcB5hwK0HMleS4i', 'user');
INSERT INTO users (username, email, password, role) VALUES('charlieBrown', 'charli3_brown@example.com', '$2y$12$6zFJYt5g5Mz9AeFWaPIbWuhsRNCktjdO7Ev4BegxmfJgk6/aSE6E6', 'user');
INSERT INTO users (username, email, password, role) VALUES('dear.daniel_19', 'clarkdaniel@example.com', '$2y$12$OKyc7BVRtJ/DK1n8XXTM7OVZnO7tKE5G.RiYC2b.6YoyZUfpLve/a', 'user');
INSERT INTO users (username, email, password, role) VALUES('sam_yang', 'samyang213@example.com', '$2y$12$lW0XVbhT8/CzEDwskIrleuupnIRa6ktrM7XnNV1MeUEhBgAw70rpi', 'user');

-- DATA FOR categories TABLE
INSERT INTO categories (name) VALUES 
   ('Electronics'), 
   ('Textbooks'),
   ('Furniture'),
   ('Clothing'),
   ('Sports & Outdoors');

INSERT INTO categories (name) VALUES
   ('Stationery');

-- DATA FOR listings TABLE 
INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (2, 2, 'Calculus: Early Transcendentals, 8th Edition', 'Used for MATH 100 and 101. Some highlighting in the first three chapters, otherwise clean. No torn pages.', 45.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (3, 2, 'Introduction to Algorithms (CLRS), 3rd Edition', 'Hardcover in great condition. Barely opened, still has the original dust jacket.', 60.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (4, 1, 'TI-84 Plus CE Graphing Calculator', 'Works perfectly, comes with the charging cable and slide-on case. Allowed in most math exams.', 85.00, 'sold', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) \
   VALUES (5, 1, 'Sony Noise-Cancelling Headphones', 'Great for studying in the library. Battery lasts about 20 hours. Minor scuff on the left ear cup.', 70.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (2, 3, 'IKEA Desk Lamp with USB Port', 'Adjustable arm, warm white light. Moving out at the end of term so it needs to go.', 12.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (3, 3, 'Foldable Study Desk', 'Fits in a dorm room, folds flat for storage. Pick up on campus only.', 35.00, 'sold', NULL); 

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (4, 4, 'Winter Parka, Size M', 'Waterproof and very warm, worn for one winter. No stains or tears.', 55.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (5, 5, 'Road Bike Helmet', 'Adjustable fit, used for one season of commuting to campus. Never been in a crash.', 25.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (4, 2, 'Campbell Biology, 12th Edition', 'Required for BIOL 116. Includes the unused online access code. Cover is slightly bent.', 80.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path) 
   VALUES (5, 2, 'Psychology: Themes and Variations, 5th Canadian Edition', 'Used for PSYO 111. A few pencil notes in the margins that erase easily.', 40.00, 'available', NULL);

INSERT INTO listings (seller_id, category_id, title, description, price, status, img_path)
   VALUES (1, 6, '12 pack Pastel Highlighters', 'Barely used highlighters, it was an impulse buy and just yesterday I realized I dont really like pastel', 33.33, 'available', NULL);

-- DATA FOR offers TABLE 
INSERT INTO offers (buyer_id, listing_id, amount, status) VALUES (4, 5, 12.00, 'pending');
INSERT INTO offers (buyer_id, listing_id, amount, status) VALUES (5, 1, 30.00, 'declined');
INSERT INTO offers (buyer_id, listing_id, amount, status) VALUES (2, 3, 80.00, 'accepted');
INSERT INTO offers (buyer_id, listing_id, amount, status) VALUES (3, 8, 20.00, 'pending');
INSERT INTO offers (buyer_id, listing_id, amount, status) VALUES (5, 6, 35.00, 'accepted');
INSERT INTO offers (buyer_id, listing_id, amount, status) VALUES (4, 4, 60.00, 'pending');
INSERT INTO offers (buyer_id, listing_id, amount, status) VALUES (2, 9, 55.00, 'declined');
