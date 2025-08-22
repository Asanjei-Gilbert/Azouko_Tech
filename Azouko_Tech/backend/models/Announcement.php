class Announcement
{
    private $db;

    public $id;
    public $title;
    public $content;
    public $created_at;
    public $updated_at;

    public function __construct($db, $id = null, $title = '', $content = '', $created_at = null, $updated_at = null)
    {
        $this->db = $db;
        $this->id = $id;
        $this->title = $title;
        $this->content = $content;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public static function all($db)
    {
        try {
            $stmt = $db->prepare("SELECT * FROM announcements ORDER BY created_at DESC");
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $announcements = [];
            foreach ($rows as $row) {
                $announcements[] = new Announcement(
                    $db,
                    $row['id'],
                    $row['title'],
                    $row['content'],
                    $row['created_at'],
                    $row['updated_at']
                );
            }
            return $announcements;
        } catch (PDOException $e) {
            error_log("Announcement all error: " . $e->getMessage());
            return [];
        }
    }

    public static function find($db, $id)
    {
        try {
            $stmt = $db->prepare("SELECT * FROM announcements WHERE id = :id LIMIT 1");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return new Announcement(
                    $db,
                    $row['id'],
                    $row['title'],
                    $row['content'],
                    $row['created_at'],
                    $row['updated_at']
                );
            }
            return null;
        } catch (PDOException $e) {
            error_log("Announcement find error: " . $e->getMessage());
            return null;
        }
    }

    public function save()
    {
        try {
            if ($this->id) {
                // Update
                $stmt = $this->db->prepare("UPDATE announcements SET title = :title, content = :content, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
                $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
                $stmt->bindParam(':title', $this->title);
                $stmt->bindParam(':content', $this->content);
                $stmt->execute();
            } else {
                // Insert
                $stmt = $this->db->prepare("INSERT INTO announcements (title, content, created_at, updated_at) VALUES (:title, :content, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
                $stmt->bindParam(':title', $this->title);
                $stmt->bindParam(':content', $this->content);
                $stmt->execute();
                $this->id = $this->db->lastInsertId();
            }
            return true;
        } catch (PDOException $e) {
            error_log("Announcement save error: " . $e->getMessage());
            return false;
        }
    }

    public function delete()
    {
        try {
            if (!$this->id) {
                return false;
            }
            $stmt = $this->db->prepare("DELETE FROM announcements WHERE id = :id");
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            error_log("Announcement delete error: " . $e->getMessage());
            return false;
        }
    }
}