-- ============================================================================
--  Digital Restaurant Menu  -  database.sql
--  Database: menu_db   (MySQL 5.7+ / MariaDB 10.3+)
--
--  HOW TO IMPORT
--   * Laragon / localhost : phpMyAdmin or HeidiSQL -> Import this whole file.
--   * AwardSpace / InfinityFree: you cannot create databases with SQL there.
--       1) Create the database in the hosting control panel,
--       2) delete the two lines "CREATE DATABASE ..." and "USE menu_db;" below,
--       3) select your database in phpMyAdmin and import the rest.
--
--  WARNING: the DROP TABLE lines make the import repeatable, but they erase
--  existing data. Do not re-import on a live site you have already edited.
--
--  Demo admin (for testing only - change it before going live, see README):
--       username: admin        password: Admin@12345
-- ============================================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS menu_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE menu_db;

DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admins;

-- ----------------------------------------------------------------------------
-- categories
-- ----------------------------------------------------------------------------
CREATE TABLE categories (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(60)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- menu_items  (foreign key -> categories.id)
-- ----------------------------------------------------------------------------
CREATE TABLE menu_items (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  category_id INT UNSIGNED  NOT NULL,
  name        VARCHAR(100)  NOT NULL,
  description VARCHAR(255)  NOT NULL DEFAULT '',
  price       DECIMAL(8,2)  NOT NULL,
  PRIMARY KEY (id),
  KEY idx_menu_items_category (category_id),
  CONSTRAINT fk_menu_items_category
    FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT chk_menu_items_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- admins
-- ----------------------------------------------------------------------------
CREATE TABLE admins (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Demo data: categories
-- ----------------------------------------------------------------------------
INSERT INTO categories (id, name) VALUES
  (1, 'Starters'),
  (2, 'Main Dishes'),
  (3, 'Desserts'),
  (4, 'Drinks'),
  (5, 'Coffee & Tea');

-- ----------------------------------------------------------------------------
-- Demo data: menu items (international cuisine, prices in EUR)
-- ----------------------------------------------------------------------------
INSERT INTO menu_items (category_id, name, description, price) VALUES
-- Starters
(1, 'Byrek me Spinaq',        'Albanian classic: flaky golden phyllo pie filled with spinach and white cheese.', 4.50),
(1, 'Bruschetta al Pomodoro', 'Italian toasted ciabatta with ripe tomatoes, garlic, basil and extra virgin olive oil.', 5.50),
(1, 'Loaded Nachos',          'Mexican tortilla chips with melted cheese, guacamole, salsa, sour cream and jalapeños.', 7.50),
(1, 'Pork Gyoza',             'Japanese pan-fried dumplings served with a tangy soy and sesame dipping sauce.', 6.50),
(1, 'French Onion Soup',      'Slow-cooked onions in rich beef broth, topped with a toasted baguette and Gruyère.', 6.00),
(1, 'Buffalo Wings',          'American-style crispy chicken wings tossed in spicy buffalo sauce with blue cheese dip.', 8.00),

-- Main Dishes
(2, 'Pizza Margherita',       'Italian wood-fired pizza with San Marzano tomatoes, mozzarella and fresh basil.', 8.50),
(2, 'Spaghetti Carbonara',    'Italian pasta with crispy guanciale, egg yolk, pecorino and black pepper.', 10.50),
(2, 'Lasagna al Forno',       'Layers of fresh pasta, slow-cooked beef ragù, béchamel and parmesan, baked until golden.', 11.50),
(2, 'Mushroom Risotto',       'Creamy Italian Arborio rice with wild mushrooms, parmesan and a hint of white wine.', 12.00),
(2, 'Classic Cheeseburger',   'American beef patty, cheddar, pickles, lettuce and house sauce in a brioche bun, with fries.', 11.00),
(2, 'Ribeye Steak',           'American-cut 300 g grilled ribeye with garlic butter, roasted potatoes and seasonal vegetables.', 24.50),
(2, 'BBQ Pork Ribs',          'Slow-smoked pork ribs glazed in smoky barbecue sauce, served with coleslaw and fries.', 18.50),
(2, 'Chicken Tacos',          'Three soft Mexican corn tortillas with grilled chicken, pico de gallo, lime and coriander.', 9.50),
(2, 'Beef Burrito',           'Mexican flour tortilla stuffed with seasoned beef, rice, black beans, cheese and salsa.', 10.50),
(2, 'Chicken Quesadilla',     'Crispy tortilla filled with melted cheese, grilled chicken and peppers, with sour cream.', 9.00),
(2, 'Salmon Sushi Platter',   'Japanese selection of 12 pieces: salmon nigiri and maki rolls with wasabi, ginger and soy.', 16.50),
(2, 'Tonkotsu Ramen',         'Japanese pork-bone broth with springy noodles, chashu pork, soft egg, nori and spring onion.', 12.50),
(2, 'Chicken Fried Rice',     'Wok-tossed jasmine rice with chicken, egg, vegetables and soy sauce.', 9.50),
(2, 'Pad Thai Noodles',       'Thai stir-fried rice noodles with shrimp, tofu, peanuts, bean sprouts and lime.', 11.00),
(2, 'Tavë Kosi',              'Traditional Albanian baked lamb with rice in a golden garlicky yogurt and egg sauce.', 10.00),
(2, 'Qebapa me Ajvar',        'Balkan grilled minced-meat sausages served with warm flatbread, onions and ajvar.', 9.00),

-- Desserts
(3, 'Crème Brûlée',           'French vanilla bean custard with a crackling caramelised sugar crust.', 6.00),
(3, 'Tiramisu',               'Italian layers of mascarpone cream, espresso-soaked savoiardi and cocoa.', 5.50),
(3, 'New York Cheesecake',    'American baked cheesecake on a buttery biscuit base with strawberry sauce.', 5.80),
(3, 'Almond Croissant',       'French butter croissant filled with almond cream and topped with flaked almonds.', 3.50),
(3, 'Chocolate Lava Cake',    'Warm dark chocolate cake with a molten centre, served with vanilla ice cream.', 6.50),
(3, 'Churros with Chocolate', 'Spanish and Mexican favourite: crisp cinnamon churros with hot chocolate sauce.', 5.50),
(3, 'Baklava',                'Balkan layers of crisp phyllo, walnuts and pistachios soaked in honey syrup.', 4.50),
(3, 'Mochi Ice Cream',        'Japanese rice-cake pockets filled with ice cream: green tea, mango and strawberry.', 5.00),
(3, 'Trileçe',                'Albanian three-milk sponge cake with a soft caramel topping.', 4.80),

-- Drinks
(4, 'Cola 33 cl',             'Classic chilled cola served with ice and lemon.', 2.50),
(4, 'Still / Sparkling Water','Natural mineral water, 50 cl bottle.', 1.50),
(4, 'Fresh Orange Juice',     'Freshly squeezed oranges, nothing added.', 3.80),
(4, 'Pomegranate Juice',      'Pure pressed pomegranate juice, rich in flavour and colour.', 4.20),
(4, 'Homemade Lemonade',      'Fresh lemon, mint and a touch of honey, served over ice.', 3.50),
(4, 'Peach Iced Tea',         'Chilled black tea infused with juicy peach.', 3.00),
(4, 'Mango Lassi',            'Indian yogurt smoothie blended with ripe mango and a pinch of cardamom.', 4.50),
(4, 'Strawberry Milkshake',   'American-style thick milkshake with fresh strawberries and whipped cream.', 4.80),
(4, 'Ayran',                  'Traditional Balkan salted yogurt drink, cold and refreshing.', 2.50),
(4, 'Virgin Mojito',          'Alcohol-free mojito with fresh mint, lime and sparkling water.', 5.50),

-- Coffee & Tea
(5, 'Espresso',               'Italian single shot of rich, aromatic espresso.', 1.50),
(5, 'Cappuccino',             'Espresso topped with steamed milk and a velvety foam.', 2.50),
(5, 'Caffè Latte',            'Smooth espresso with plenty of steamed milk.', 3.00),
(5, 'Flat White',             'Australian-style double espresso with silky microfoam.', 3.20),
(5, 'Turkish Coffee',         'Balkan-style coffee brewed slowly in a džezva, served with a glass of water.', 2.00),
(5, 'Hot Chocolate',          'Thick Belgian chocolate melted into hot milk, topped with cream.', 3.50),
(5, 'Matcha Latte',           'Japanese ceremonial-grade green tea whisked with steamed milk.', 4.20),
(5, 'Moroccan Mint Tea',      'Green tea with fresh mint, sweetened and served in a traditional pot.', 3.00),
(5, 'English Breakfast Tea',  'Strong, classic black tea served with milk or lemon.', 2.50);

-- ----------------------------------------------------------------------------
-- Demo admin account (password is stored as a bcrypt hash, never in plain text)
--   username: admin     password: Admin@12345    <-- CHANGE BEFORE GOING LIVE
-- ----------------------------------------------------------------------------
INSERT INTO admins (username, password_hash) VALUES
  ('admin', '$2y$10$.aq.X1DeQqbAgzvTOegA0.pLHj9ll2JDh4Vl1ZvzRgiAEmCNY7jIW');
