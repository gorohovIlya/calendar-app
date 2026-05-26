<?php

require_once __DIR__ . '/Model.php';

class Event extends Model
{
    public function getAllEvents(int $userId): array
    {
        $request = "SELECT * FROM events WHERE user_id = :user_id ORDER BY datetime ASC";
        $stmt = $this->pdo->prepare($request);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: []; 
    }
    
    public function getEventById(int $id, int $userId)
    {
        $request = "SELECT * FROM events WHERE id = :id AND user_id = :user_id";
        $stmt = $this->pdo->prepare($request);
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getEventsByStatus(int $userId, string $status): array
    {
        $request = "SELECT * FROM events WHERE user_id = :user_id AND status = :status ORDER BY datetime ASC";
        $stmt = $this->pdo->prepare($request);
        $stmt->execute(['user_id' => $userId, 'status' => $status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getEventsByDate(int $userId, string $date): array
    {
        $request = "SELECT * FROM events WHERE user_id = :user_id AND DATE(datetime) = :date ORDER BY datetime ASC";
        $stmt = $this->pdo->prepare($request);
        $stmt->execute(['user_id' => $userId, 'date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
    
    public function getEventsByWeek(int $userId): array
    {
        $request = "SELECT * FROM events 
                    WHERE user_id = :user_id 
                    AND YEAR(datetime) = YEAR(NOW())
                    AND WEEK(datetime) = WEEK(NOW())
                    ORDER BY datetime ASC";
        $stmt = $this->pdo->prepare($request);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
    
    public function getUpcomingEvents(int $userId): array
    {
        $request = "SELECT * FROM events 
                    WHERE user_id = :user_id 
                    AND status = 'pending' 
                    AND datetime >= NOW()
                    ORDER BY datetime ASC";
        $stmt = $this->pdo->prepare($request);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function markOverdueEvents(int $userId): void
    {
        $request = "UPDATE events 
                    SET status = 'overdue' 
                    WHERE user_id = :user_id 
                    AND datetime < NOW() 
                    AND status = 'pending'";
        $stmt = $this->pdo->prepare($request);
        $stmt->execute(['user_id' => $userId]);
    }

    public function markEventAsCompleted(int $id, int $userId): bool
    {
        $request = "UPDATE events SET status = 'completed' WHERE id = :id AND user_id = :user_id";
        $stmt = $this->pdo->prepare($request);
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function editEvent(int $id, int $userId, array $params): bool
    {
        $request = "UPDATE events 
                    SET topic = :topic,
                        type = :type,
                        place = :place,
                        datetime = :datetime,
                        duration = :duration,
                        comment = :comment,
                        status = :status
                    WHERE id = :id AND user_id = :user_id";
        
        $stmt = $this->pdo->prepare($request);
        return $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'topic' => $params['topic'],
            'type' => $params['type'],
            'place' => $params['place'],
            'datetime' => $params['datetime'],
            'duration' => $params['duration'],
            'comment' => $params['comment'],
            'status' => $params['status']
        ]);
    }

    public function addEvent(int $userId, array $event): bool
    {
        $request = "INSERT INTO events (user_id, topic, type, place, datetime, duration, comment, status)
                    VALUES (:user_id, :topic, :type, :place, :datetime, :duration, :comment, :status)";

        $stmt = $this->pdo->prepare($request);
        return $stmt->execute([
            'user_id' => $userId,
            'topic' => $event['topic'],
            'type' => $event['type'],
            'place' => $event['place'],
            'datetime' => $event['datetime'],
            'duration' => $event['duration'],
            'comment' => $event['comment'],
            'status' => 'pending'
        ]);
    }
    
    public function deleteEvent(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM events WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}