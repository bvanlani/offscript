<?php

/**
 * Adds a post to the post table
 * 
 * @param PDO $pdo
 * @param string $title
 * @param string $summary
 * @param string $thumbnailAddress
 * @param string $thumbnailCaption
 * @param string $body
 * @param int $userId
 * 
 * @return int
 */
function addPost(PDO $pdo, $title, $summary, $body, $userId){
    
    //Prepare the insert query
    $sql = "
        INSERT INTO
            post
            (title, summary, body, user_id, created_at)
            VALUES
            (:title, :summary, :body, :user_id, :created_at)
    ";
    $stmt = $pdo->prepare($sql);
    if($stmt === false){
        throw new Exception('Could not prepare post insert query');
    }

    //Now run the query, with these parameters
    $result = $stmt->execute(
        array(
            'title' => $title,
            'summary' => $summary,
            'body' => $body,
            'user_id' => $userId,
            'created_at' => getSqlDateForNow(),
        )
    );
    if($result === false){
        throw new Exception('Could not run post insert query');
    }

    return $pdo->lastInsertId();
}

/**
 * Edits a post in the post table
 * 
 * @param PDO $pdo
 * @param string $title
 * @param string $summary
 * @param string $thumbnailAddress
 * @param string $thumbnailCaption
 * @param string $body
 * @param int $postId
 * 
 * @return boolean
 */
function editPost(PDO $pdo, $title, $summary, $body, $postId){
    
    //Prepare the insert query
    $sql = "
        UPDATE
            post
        SET
            title = :title,
            summary = :summary,
            body = :body,
            updated_at = :updated_at
        WHERE
            id = :post_id
    ";
    $stmt = $pdo->prepare($sql);
    if($stmt === false){
        throw new Exception('Could not prepare post update query');
    }

    //Now run the query, with these parameters
    $result = $stmt->execute(
        array(
            'title' => $title,
            'summary' => $summary,
            'body' => $body,
            'post_id' => $postId,
            'updated_at' => getSqlDateForNow(),
        )
    );
    if($result === false){
        throw new Exception('Could not run post update query');
    }
    return true;
}