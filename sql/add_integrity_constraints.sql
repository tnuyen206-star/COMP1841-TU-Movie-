-- Add database-level integrity constraints identified in QA audit (DT-004)
USE `tu_movies`;

ALTER TABLE `users`
  ADD UNIQUE KEY `uq_users_email` (`email`);

ALTER TABLE `reviews`
  ADD KEY `fk_review_user` (`user_id`),
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
