-- ==============================
-- CREATE DATABASE
-- ==============================
CREATE DATABASE IF NOT EXISTS blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog;

-- ==============================
-- TABLE: users
-- ==============================
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  email VARCHAR(100),
  fullname VARCHAR(100),
  role ENUM('user','admin') DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL DEFAULT NULL
);

-- ==============================
-- TABLE: posts
-- ==============================
CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  slug VARCHAR(255),
  content TEXT,
  excerpt TEXT,
  user_id INT,
  category VARCHAR(100),
  tags VARCHAR(255),
  views INT DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ==============================
-- TABLE: comments
-- ==============================
CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  post_id INT,
  parent_id INT DEFAULT 0,
  name VARCHAR(100),
  email VARCHAR(100),
  content TEXT,
  user_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (post_id) REFERENCES posts(id)
);

-- ==============================
-- SAMPLE USERS (5 users, 1 admin) | password: 123456
-- ==============================
INSERT INTO users(username,password,email,fullname,role) VALUES
('admin', '$2y$10$G/2pcS5OJ7J/osgpBWJRE.wNIvJMgnxU6zNTxi4mbwDUM15kVOHo6', 'admin@blog.com','Admin','admin'),
('user1', '$2y$10$G/2pcS5OJ7J/osgpBWJRE.wNIvJMgnxU6zNTxi4mbwDUM15kVOHo6', 'u1@test.com','User One','user'),
('user2', '$2y$10$G/2pcS5OJ7J/osgpBWJRE.wNIvJMgnxU6zNTxi4mbwDUM15kVOHo6', 'u2@test.com','User Two','user'),
('user3', '$2y$10$G/2pcS5OJ7J/osgpBWJRE.wNIvJMgnxU6zNTxi4mbwDUM15kVOHo6', 'u3@test.com','User Three','user'),
('user4', '$2y$10$G/2pcS5OJ7J/osgpBWJRE.wNIvJMgnxU6zNTxi4mbwDUM15kVOHo6', 'u4@test.com','User Four','user');

-- password = 123456 for all

-- ==============================
-- SAMPLE POSTS (10 posts)
-- ==============================
INSERT INTO posts(title, slug, content, excerpt, user_id, category, tags) VALUES
('Post 1','post-1','Content of post 1','Excerpt of post 1',2,'General','tag1,tag2'),
('Post 2','post-2','Content of post 2','Excerpt of post 2',2,'General','tag2,tag3'),
('Post 3','post-3','Content of post 3','Excerpt of post 3',3,'News','tag1'),
('Post 4','post-4','Content of post 4','Excerpt of post 4',3,'News','tag3'),
('Post 5','post-5','Content of post 5','Excerpt of post 5',4,'Tech','tag2'),
('Post 6','post-6','Content of post 6','Excerpt of post 6',4,'Tech','tag1,tag3'),
('Post 7','post-7','Content of post 7','Excerpt of post 7',5,'Life','tag4'),
('Post 8','post-8','Content of post 8','Excerpt of post 8',5,'Life','tag2'),
('Post 9','post-9','Content of post 9','Excerpt of post 9',2,'General','tag1,tag4'),
('Post 10','post-10','Content of post 10','Excerpt of post 10',3,'News','tag3');

-- ==============================
-- SAMPLE COMMENTS (20 comments, nhiều cấp)
-- ==============================
INSERT INTO comments(post_id,parent_id,name,email,content,user_id) VALUES
(1,0,'User One','u1@test.com','Great post!',2),
(1,0,'User Two','u2@test.com','Nice article.',3),
(1,1,'User Three','u3@test.com','I agree!',3),
(1,1,'User Four','u4@test.com','Me too!',4),
(2,0,'User One','u1@test.com','Interesting post.',2),
(2,5,'User Two','u2@test.com','Thanks for sharing.',3),
(2,5,'User Three','u3@test.com','Good read.',4),
(3,0,'User Four','u4@test.com','Loved it!',4),
(3,8,'User One','u1@test.com','Indeed!',2),
(4,0,'User Two','u2@test.com','Informative.',3),
(5,0,'User Three','u3@test.com','Helpful tips.',4),
(5,11,'User Four','u4@test.com','Thank you!',5),
(6,0,'User One','u1@test.com','Awesome!',2),
(6,13,'User Two','u2@test.com','Agree!',3),
(7,0,'User Three','u3@test.com','Nice post!',4),
(7,0,'User Four','u4@test.com','Great!',5),
(8,0,'User One','u1@test.com','Well written.',2),
(9,0,'User Two','u2@test.com','Good job.',3),
(10,0,'User Three','u3@test.com','Excellent!',4);
