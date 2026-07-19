<?php

class Streaming_model
{
    private $table = 'streaming';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function jumlahStreaming()
    {
        $this->db->query("
            SELECT COUNT(*) total
            FROM {$this->table}
        ");

        return $this->db->single()['total'];
    }

    public function getStreamingPagination($limit, $offset)
    {
        $this->db->query("
            SELECT
                s.*,
                a.judul,
                e.nomor_episode
            FROM {$this->table} s
            JOIN episode e
                ON s.id_episode = e.id_episode
            JOIN anime a
                ON e.id_anime = a.id_anime
            ORDER BY
                a.judul,
                e.nomor_episode,
                s.urutan
            LIMIT :limit OFFSET :offset
        ");

        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function getStreamingById($id)
    {
        $this->db->query("
            SELECT *
            FROM {$this->table}
            WHERE id_streaming = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function searchStreaming($keyword, $limit, $offset)
    {
        $sql = "
        SELECT
            s.*,
            a.judul,
            e.nomor_episode
        FROM {$this->table} s
        JOIN episode e
            ON s.id_episode = e.id_episode
        JOIN anime a
            ON e.id_anime = a.id_anime
        WHERE
            a.judul LIKE :keyword
            OR
            s.server LIKE :keyword
        ORDER BY
            a.judul,
            e.nomor_episode,
            s.urutan
        LIMIT :limit OFFSET :offset
        ";

        return $this->db->paginationSearch(
            $sql,
            $keyword,
            $limit,
            $offset
        );
    }

    public function jumlahSearchStreaming($keyword)
    {
        $sql = "
        SELECT COUNT(*) total
        FROM {$this->table} s
        JOIN episode e
            ON s.id_episode = e.id_episode
        JOIN anime a
            ON e.id_anime = a.id_anime
        WHERE
            a.judul LIKE :keyword
            OR
            s.server LIKE :keyword
        ";

        return $this->db->countSearch(
            $sql,
            $keyword
        );
    }

    public function tambahStreaming($data)
    {
        $this->db->query("
            INSERT INTO {$this->table}
            (
                id_episode,
                server,
                embed_url,
                urutan,
                status
            )
            VALUES
            (
                :episode,
                :server,
                :embed,
                :urutan,
                :status
            )
        ");

        $this->db->bind(':episode', $data['id_episode']);
        $this->db->bind(':server', $data['server']);
        $this->db->bind(':embed', $data['embed_url']);
        $this->db->bind(':urutan', $data['urutan']);
        $this->db->bind(':status', $data['status']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function ubahStreaming($data)
    {
        $this->db->query("
            UPDATE {$this->table}
            SET
                id_episode = :episode,
                server = :server,
                embed_url = :embed,
                urutan = :urutan,
                status = :status
            WHERE
                id_streaming=:id
        ");

        $this->db->bind(':id', $data['id_streaming']);
        $this->db->bind(':episode', $data['id_episode']);
        $this->db->bind(':server', $data['server']);
        $this->db->bind(':embed', $data['embed_url']);
        $this->db->bind(':urutan', $data['urutan']);
        $this->db->bind(':status', $data['status']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function hapusStreaming($id)
    {
        $this->db->query("
            DELETE FROM {$this->table}
            WHERE id_streaming = :id
        ");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getStreamingByEpisode($idEpisode)
    {
        $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE id_episode = :id
        AND status = 'Aktif'
        ORDER BY urutan ASC
    ");

        $this->db->bind(':id', $idEpisode);

        return $this->db->resultSet();
    }
}
