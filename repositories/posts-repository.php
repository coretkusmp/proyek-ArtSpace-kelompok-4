<?php

require_once __DIR__ . "/../config/database.php";

function getPosts($sort = "")
{
    global $pdo;

    $order = $sort === "asc" ? "title ASC" : ($sort === "desc" ? "title DESC" : "created_at DESC");

    $query = "SELECT * FROM posts ORDER BY $order";
    $stmt = $pdo->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll();
}

function getPost($id)
{
    global $pdo;

    $query = "SELECT * FROM posts WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["id" => $id]);

    return $stmt->fetch();
}

function getPostsByUser($userId)
{
    global $pdo;

    $query = "SELECT * FROM posts WHERE posted_by = :user_id ORDER BY created_at DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["user_id" => $userId]);

    return $stmt->fetchAll();
}

function createPost($title, $description, $picture, $types, $userId)
{
    global $pdo;

    $query = "INSERT INTO posts (title, description, picture, types, posted_by) 
              VALUES (:title, :description, :picture, :types, :posted_by)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        "title" => $title,
        "description" => $description,
        "picture" => $picture,
        "types" => $types,
        "posted_by" => $userId,
    ]);

    return (int) $pdo->lastInsertId();
}

function updatePost($id, $title, $description, $types, $picture = null)
{
    global $pdo;

    if ($picture !== null) {
        $query = "UPDATE posts SET title = :title, description = :description, types = :types, picture = :picture WHERE id = :id";
        $params = [
            "title" => $title,
            "description" => $description,
            "types" => $types,
            "picture" => $picture,
            "id" => $id,
        ];
    } else {
        $query = "UPDATE posts SET title = :title, description = :description, types = :types WHERE id = :id";
        $params = [
            "title" => $title,
            "description" => $description,
            "types" => $types,
            "id" => $id,
        ];
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
}

function deletePost($id)
{
    global $pdo;

    $query = "DELETE FROM posts WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["id" => $id]);
}

function incrementView($id)
{
    global $pdo;

    $query = "UPDATE posts SET view = view + 1 WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["id" => $id]);
}

function getUserVote($userId, $postId)
{
    global $pdo;

    $query = "SELECT vote FROM post_votes WHERE user_id = :user_id AND post_id = :post_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        "user_id" => $userId,
        "post_id" => $postId,
    ]);

    $row = $stmt->fetch();
    return $row ? (int) $row['vote'] : 0;
}

function setVote($userId, $postId, $vote)
{
    global $pdo;

    $existing = getUserVote($userId, $postId);

    if ($existing === $vote) {
        $query = "DELETE FROM post_votes WHERE user_id = :user_id AND post_id = :post_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            "user_id" => $userId,
            "post_id" => $postId,
        ]);
        if ($vote === 1) {
            $pdo->prepare("UPDATE posts SET upvote = GREATEST(upvote - 1, 0) WHERE id = :id")->execute(["id" => $postId]);
        } else {
            $pdo->prepare("UPDATE posts SET downvote = GREATEST(downvote - 1, 0) WHERE id = :id")->execute(["id" => $postId]);
        }
        return 0;
    }

    if ($existing === 0) {
        $query = "INSERT INTO post_votes (user_id, post_id, vote) VALUES (:user_id, :post_id, :vote)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            "user_id" => $userId,
            "post_id" => $postId,
            "vote" => $vote,
        ]);
        if ($vote === 1) {
            $pdo->prepare("UPDATE posts SET upvote = upvote + 1 WHERE id = :id")->execute(["id" => $postId]);
        } else {
            $pdo->prepare("UPDATE posts SET downvote = downvote + 1 WHERE id = :id")->execute(["id" => $postId]);
        }
        return $vote;
    }

    $query = "UPDATE post_votes SET vote = :vote WHERE user_id = :user_id AND post_id = :post_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        "vote" => $vote,
        "user_id" => $userId,
        "post_id" => $postId,
    ]);

    if ($vote === 1) {
        $pdo->prepare("UPDATE posts SET upvote = upvote + 1, downvote = GREATEST(downvote - 1, 0) WHERE id = :id")->execute(["id" => $postId]);
    } else {
        $pdo->prepare("UPDATE posts SET downvote = downvote + 1, upvote = GREATEST(upvote - 1, 0) WHERE id = :id")->execute(["id" => $postId]);
    }
    return $vote;
}

function searchPosts($keyword, $sort = "")
{
    global $pdo;
    $order = $sort === "asc" ? "title ASC" : ($sort === "desc" ? "title DESC" : "created_at DESC");
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE title LIKE :q1 OR description LIKE :q2 ORDER BY $order");
    $stmt->execute([
        "q1" => "%$keyword%",
        "q2" => "%$keyword%"
    ]);
    return $stmt->fetchAll();
}

function getPostsByType($type)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE FIND_IN_SET(:type, types) ORDER BY created_at DESC");
    $stmt->execute(["type" => $type]);
    return $stmt->fetchAll();
}