<?php

class Download_model
{
    private $table = 'download';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllDownload()
    {
        $this->db->query("
            SELECT
                d.*,
                a.judul,
                e.nomor_episode
            FROM {$this->table} d
            JOIN episode e
                ON d.id_episode=e.id_episode
            JOIN anime a
                ON e.id_anime=a.id_anime
            ORDER BY a.judul,e.nomor_episode
        ");

        return $this->db->resultSet();
    }

    public function getDownloadById($id)
    {
        $this->db->query("
            SELECT *
            FROM {$this->table}
            WHERE id_download = :id
        ");

        $this->db->bind(':id', $id);

        return $this->db->single();
    }

    public function jumlahDownload()
    {
        $this->db->query("
        SELECT COUNT(*) total
        FROM {$this->table}
    ");

        return $this->db->single()['total'];
    }

    public function getDownloadPagination($limit, $offset)
    {
        $sql = "
        SELECT
            d.*,
            a.judul,
            e.nomor_episode
        FROM {$this->table} d
        JOIN episode e
        ON d.id_episode = e.id_episode
        JOIN anime a
        ON e.id_anime = a.id_anime
        ORDER BY
        a.judul,
        e.nomor_episode
        LIMIT :limit OFFSET :offset
    ";

        $this->db->query($sql);

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function searchDownload($keyword, $limit, $offset)
    {
        $sql = "
        SELECT
            d.*,
            a.judul,
            e.nomor_episode
        FROM {$this->table} d
        JOIN episode e
        ON d.id_episode = e.id_episode
        JOIN anime a
        ON e.id_anime = a.id_anime
        WHERE
            a.judul LIKE :keyword
            OR
            d.server LIKE :keyword
            OR
            d.resolusi LIKE :keyword
        ORDER BY
            a.judul,
            e.nomor_episode
        LIMIT :limit OFFSET :offset
    ";

        return $this->db->paginationSearch(
            $sql,
            $keyword,
            $limit,
            $offset
        );
    }

    public function jumlahSearchDownload($keyword)
    {
        $sql = "
        SELECT
            COUNT(*) total
        FROM {$this->table} d
        JOIN episode e
        ON d.id_episode = e.id_episode
        JOIN anime a
        ON e.id_anime = a.id_anime
        WHERE
            a.judul LIKE :keyword
            OR
            d.server LIKE :keyword
            OR
            d.resolusi LIKE :keyword
    ";

        return $this->db->countSearch($sql, $keyword);
    }

    public function tambahDownload($data)
    {
        $this->db->query("
            INSERT INTO {$this->table}
            (
                id_episode,
                resolusi,
                server,
                link_download,
                ukuran
            )
            VALUES
            (
                :episode,
                :resolusi,
                :server,
                :link,
                :ukuran
            )
        ");

        $this->db->bind(':episode', $data['id_episode']);
        $this->db->bind(':resolusi', $data['resolusi']);
        $this->db->bind(':server', $data['server']);
        $this->db->bind(':link', $data['link_download']);
        $this->db->bind(':ukuran', $data['ukuran']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function ubahDownload($data)
    {
        $this->db->query("
            UPDATE {$this->table}
            SET
                id_episode = :episode,
                resolusi = :resolusi,
                server = :server,
                link_download = :link,
                ukuran = :ukuran
            WHERE id_download = :id
        ");

        $this->db->bind(':id', $data['id_download']);
        $this->db->bind(':episode', $data['id_episode']);
        $this->db->bind(':resolusi', $data['resolusi']);
        $this->db->bind(':server', $data['server']);
        $this->db->bind(':link', $data['link_download']);
        $this->db->bind(':ukuran', $data['ukuran']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function hapusDownload($id)
    {
        $this->db->query("
            DELETE FROM {$this->table}
            WHERE id_download=:id
        ");

        $this->db->bind(':id', $id);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function getDownloadByEpisode($idEpisode)
    {
        $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE id_episode = :episode
        ORDER BY resolusi ASC, server ASC
    ");

        $this->db->bind(':episode', $idEpisode);

        return $this->db->resultSet();
    }
}
