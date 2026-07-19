<?php

class Jadwal_model
{
    private $table = 'jadwal';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    private function baseQuery()
    {
        return "
        SELECT
            j.*,
            a.judul,
            a.slug,
            a.cover,
            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_slug
        FROM {$this->table} j
        INNER JOIN anime a
            ON j.id_anime = a.id_anime
    ";
    }

    public function jumlahJadwal()
    {
        $this->db->query("
            SELECT COUNT(*) AS total
            FROM {$this->table}
        ");

        return $this->db->single()['total'];
    }

    public function getJadwalPagination($limit, $offset)
    {
        $query = $this->baseQuery() . "
        ORDER BY
            FIELD(
                j.hari,
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu',
                'Minggu'
            ),
            j.jam_rilis ASC
        LIMIT :limit OFFSET :offset
    ";

        $this->db->query($query);

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function getJadwalById($id)
    {
        $this->db->query("
            SELECT *
            FROM {$this->table}
            WHERE id_jadwal=:id
        ");

        $this->db->bind(':id', $id);

        return $this->db->single();
    }

    public function tambahJadwal($data)
    {
        $this->db->query("
            INSERT INTO {$this->table}
            (
                id_anime,
                hari,
                jam_rilis,
                timezone
            )
            VALUES
            (
                :anime,
                :hari,
                :jam,
                :timezone
            )
        ");

        $this->db->bind(':anime', $data['id_anime']);
        $this->db->bind(':hari', $data['hari']);
        $this->db->bind(':jam', $data['jam_rilis']);
        $this->db->bind(':timezone', $data['timezone']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahJadwal($data)
    {
        $this->db->query("
            UPDATE {$this->table}
            SET
                id_anime=:anime,
                hari=:hari,
                jam_rilis=:jam,
                timezone=:timezone
            WHERE id_jadwal=:id
        ");

        $this->db->bind(':id', $data['id_jadwal']);
        $this->db->bind(':anime', $data['id_anime']);
        $this->db->bind(':hari', $data['hari']);
        $this->db->bind(':jam', $data['jam_rilis']);
        $this->db->bind(':timezone', $data['timezone']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusJadwal($id)
    {
        $this->db->query("
            DELETE FROM {$this->table}
            WHERE id_jadwal=:id
        ");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getSemuaJadwal()
    {
        $query = $this->baseQuery() . "
        ORDER BY
            FIELD(
                j.hari,
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu',
                'Minggu'
            ),
            j.jam_rilis ASC
    ";

        $this->db->query($query);

        return $this->db->resultSet();
    }

    public function getJadwalPerHari()
    {
        $hasil = [
            'Senin' => [],
            'Selasa' => [],
            'Rabu' => [],
            'Kamis' => [],
            'Jumat' => [],
            'Sabtu' => [],
            'Minggu' => []
        ];

        foreach ($this->getSemuaJadwal() as $item) {
            $hasil[$item['hari']][] = $item;
        }

        return $hasil;
    }

    public function getAnimeByHari($hari)
    {
        $this->db->query("
        SELECT
            a.*,
            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_slug,
            (
                SELECT COUNT(*)
                FROM episode e
                WHERE e.id_anime = a.id_anime
            ) AS episode,
            GROUP_CONCAT(
                DISTINCT g.nama_genre
                ORDER BY g.nama_genre
                SEPARATOR ','
            ) AS genre
        FROM jadwal j
        INNER JOIN anime a
            ON j.id_anime = a.id_anime
        LEFT JOIN anime_genre ag
            ON a.id_anime = ag.id_anime
        LEFT JOIN genre g
            ON ag.id_genre = g.id_genre
        WHERE j.hari = :hari
        GROUP BY a.id_anime
        ORDER BY j.jam_rilis ASC
    ");

        $this->db->bind(':hari', ucfirst($hari));

        return $this->db->resultSet();
    }
}
