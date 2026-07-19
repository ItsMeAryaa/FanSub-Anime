<?php

class Anime_model
{
    private $table = 'anime';
    private $db;

    private function baseQuery()
    {
        return "
        SELECT
            a.*,
            f.nama_fansub,

            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_slug,

            (
                SELECT e.nomor_episode
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_pertama,

            GROUP_CONCAT(
                g.nama_genre
                ORDER BY g.nama_genre
                SEPARATOR ', '
            ) AS genre

        FROM {$this->table} a
        LEFT JOIN fansub f
            ON a.id_fansub = f.id_fansub
        LEFT JOIN anime_genre ag
            ON a.id_anime = ag.id_anime
        LEFT JOIN genre g
            ON ag.id_genre = g.id_genre
        ";
    }

    public function __construct()
    {
        $this->db = new Database;
    }

    public function jumlahAnime()
    {
        $this->db->query("
        SELECT COUNT(*) AS total
        FROM {$this->table}
    ");

        return $this->db->single()['total'];
    }

    public function getAnimePagination($limit, $offset)
    {
        $query = "
        SELECT
            a.*,
            f.nama_fansub,
            GROUP_CONCAT(
                g.nama_genre
                ORDER BY g.nama_genre
                SEPARATOR ', '
            ) AS genre
        FROM anime a
        LEFT JOIN fansub f
            ON a.id_fansub = f.id_fansub
        LEFT JOIN anime_genre ag
            ON a.id_anime = ag.id_anime
        LEFT JOIN genre g
            ON ag.id_genre = g.id_genre
        GROUP BY a.id_anime
        ORDER BY a.judul ASC
        LIMIT :limit OFFSET :offset
    ";

        $this->db->query($query);

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function getAnimeById($id)
    {
        $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE id_anime = :id
    ");

        $this->db->bind(':id', $id);

        return $this->db->single();
    }

    public function getAnimeBySlug($slug)
    {
        $query = "
        SELECT
            a.*,
            f.nama_fansub,
            GROUP_CONCAT(
                g.nama_genre
                ORDER BY g.nama_genre
                SEPARATOR ', '
            ) AS genre
        FROM {$this->table} a
        LEFT JOIN fansub f
            ON a.id_fansub = f.id_fansub
        LEFT JOIN anime_genre ag
            ON a.id_anime = ag.id_anime
        LEFT JOIN genre g
            ON ag.id_genre = g.id_genre
        WHERE a.slug = :slug
        GROUP BY a.id_anime
    ";

        $this->db->query($query);

        $this->db->bind(':slug', $slug);

        return $this->db->single();
    }

    public function tambahAnime($data)
    {
        $slug = Slug::generateUnique(
            $this->db,
            $this->table,
            'slug',
            $data['judul']
        );

        $query = "
        INSERT INTO {$this->table}
        (
            judul,
            slug,
            id_fansub,
            sinopsis,
            cover,
            status,
            tipe,
            season,
            tahun,
            studio,
            episode,
            durasi,
            rating
        )
        VALUES
        (
            :judul,
            :slug,
            :fansub,
            :sinopsis,
            :cover,
            :status,
            :tipe,
            :season,
            :tahun,
            :studio,
            :episode,
            :durasi,
            :rating
        )
    ";

        $this->db->query($query);

        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':slug', $slug);
        $this->db->bind(':fansub', $data['id_fansub']);
        $this->db->bind(':sinopsis', $data['sinopsis']);
        $this->db->bind(':cover', $data['cover']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':tipe', $data['tipe']);
        $this->db->bind(':season', $data['season']);
        $this->db->bind(':tahun', $data['tahun']);
        $this->db->bind(':studio', $data['studio']);
        $this->db->bind(':episode', $data['episode']);
        $this->db->bind(':durasi', $data['durasi']);
        $this->db->bind(':rating', $data['rating']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function ubahAnime($data)
    {
        $slug = Slug::generateUnique(
            $this->db,
            $this->table,
            'slug',
            $data['judul'],
            'id_anime',
            $data['id_anime']
        );

        $query = "
        UPDATE {$this->table}
        SET
            judul = :judul,
            slug = :slug,
            id_fansub = :fansub,
            status = :status,
            tipe = :tipe,
            season = :season,
            tahun = :tahun,
            studio = :studio,
            episode = :episode,
            rating = :rating,
            durasi = :durasi,
            sinopsis = :sinopsis,
            cover = :cover
        WHERE
            id_anime = :id
    ";

        $this->db->query($query);

        $this->db->bind(':id', $data['id_anime']);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':slug', $slug);
        $this->db->bind(':fansub', $data['id_fansub']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':tipe', $data['tipe']);
        $this->db->bind(':season', $data['season']);
        $this->db->bind(':tahun', $data['tahun']);
        $this->db->bind(':studio', $data['studio']);
        $this->db->bind(':episode', $data['episode']);
        $this->db->bind(':rating', $data['rating']);
        $this->db->bind(':durasi', $data['durasi']);
        $this->db->bind(':sinopsis', $data['sinopsis']);
        $this->db->bind(':cover', $data['cover']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    public function hapusAnime($id)
    {
        $this->db->query("
        DELETE FROM {$this->table}
        WHERE id_anime = :id
    ");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusGenreAnime($idAnime)
    {
        $this->db->query("
        DELETE FROM anime_genre
        WHERE id_anime = :id
    ");

        $this->db->bind(':id', $idAnime);

        $this->db->execute();
    }

    public function getLastId()
    {
        $this->db->query("SELECT LAST_INSERT_ID() AS id");
        return $this->db->single()['id'];
    }

    public function simpanGenre($idAnime, $genre)
    {
        foreach ($genre as $idGenre) {

            $this->db->query("
            INSERT INTO anime_genre
            (
                id_anime,
                id_genre
            )
            VALUES
            (
                :anime,
                :genre
            )
        ");

            $this->db->bind(':anime', $idAnime);
            $this->db->bind(':genre', $idGenre);

            $this->db->execute();
        }
    }

    public function getGenreAnime($id)
    {
        $this->db->query("
        SELECT id_genre
        FROM anime_genre
        WHERE id_anime = :id
    ");

        $this->db->bind(':id', $id);

        return $this->db->resultSet();
    }

    public function getAnimeOption()
    {
        $this->db->query("
        SELECT
            id_anime,
            judul
        FROM {$this->table}
        ORDER BY judul ASC
    ");

        return $this->db->resultSet();
    }

    public function searchAnime($keyword, $limit, $offset)
    {
        $sql = "
        SELECT *
        FROM {$this->table}
        WHERE judul LIKE :keyword
        ORDER BY judul
        LIMIT :limit OFFSET :offset
    ";

        return $this->db->paginationSearch(
            $sql,
            $keyword,
            $limit,
            $offset
        );
    }

    public function jumlahSearchAnime($keyword)
    {
        $sql = "
        SELECT COUNT(*) total
        FROM {$this->table}
        WHERE judul LIKE :keyword
    ";

        return $this->db->countSearch(
            $sql,
            $keyword
        );
    }

    public function getAnimePopuler($limit = 3)
    {
        $query = $this->baseQuery() . "
        GROUP BY a.id_anime
        ORDER BY
            a.views DESC,
            a.rating DESC
        LIMIT :limit
    ";

        $this->db->query($query);

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function getAnimeTerbaru($limit = 8)
    {
        $query = $this->baseQuery() . "
        GROUP BY a.id_anime
        ORDER BY
            a.id_anime DESC
        LIMIT :limit
    ";

        $this->db->query($query);

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function getAnimeOngoing($limit = 8)
    {
        $query = $this->baseQuery() . "
        WHERE a.status = 'Ongoing'
        GROUP BY a.id_anime
        ORDER BY
            a.judul ASC
        LIMIT :limit
    ";

        $this->db->query($query);

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function getAnimeCompleted($limit = 8)
    {
        $query = $this->baseQuery() . "
        WHERE a.status = 'Completed'
        GROUP BY a.id_anime
        ORDER BY
            a.judul ASC
        LIMIT :limit
    ";

        $this->db->query($query);

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function tambahViews($id)
    {
        $this->db->query("
        UPDATE {$this->table}
        SET views = views + 1
        WHERE id_anime = :id
    ");

        $this->db->bind(':id', $id);

        $this->db->execute();
    }

    public function filterAnime($keyword = '', $genre = '', $status = '')
    {
        $query = $this->baseQuery() . " WHERE 1=1";

        if (!empty($keyword)) {
            $query .= " AND a.judul LIKE :keyword ";
        }

        if (!empty($genre)) {
            $query .= " AND g.slug = :genre ";
        }

        if (!empty($status)) {
            $query .= " AND a.status = :status ";
        }

        $query .= "
        GROUP BY a.id_anime
        ORDER BY a.judul ASC
    ";

        $this->db->query($query);

        if (!empty($keyword)) {
            $this->db->bind(':keyword', "%{$keyword}%");
        }

        if (!empty($genre)) {
            $this->db->bind(':genre', $genre);
        }

        if (!empty($status)) {
            $this->db->bind(':status', $status);
        }

        return $this->db->resultSet();
    }

    public function getAnimeByGenre($slug)
    {
        $query = $this->baseQuery() . "
        WHERE g.slug = :slug
        GROUP BY a.id_anime
        ORDER BY
            a.rating DESC,
            a.judul ASC
    ";
        $this->db->query($query);
        $this->db->bind(':slug', $slug);
        return $this->db->resultSet();
    }

    public function searchAnimeUser($keyword)
    {
        $this->db->query("
        SELECT
            a.*,
            (
                SELECT COUNT(*)
                FROM episode e
                WHERE e.id_anime = a.id_anime
            ) AS episode,
            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_slug,
            GROUP_CONCAT(
                DISTINCT g.nama_genre
                ORDER BY g.nama_genre
                SEPARATOR ','
            ) AS genre
        FROM anime a
        LEFT JOIN anime_genre ag
            ON a.id_anime = ag.id_anime
        LEFT JOIN genre g
            ON ag.id_genre = g.id_genre
        WHERE
            a.judul LIKE :keyword
        GROUP BY a.id_anime
        ORDER BY
            a.rating DESC,
            a.judul ASC
    ");

        $this->db->bind(':keyword', "%{$keyword}%");

        return $this->db->resultSet();
    }

    public function getAnimeCompletedPagination($limit, $offset)
    {
        $this->db->query("
        SELECT
            a.*,
            (
                SELECT GROUP_CONCAT(g.nama_genre SEPARATOR ', ')
                FROM anime_genre ag
                JOIN genre g
                    ON ag.id_genre = g.id_genre
                WHERE ag.id_anime = a.id_anime
            ) AS genre,
            (
                SELECT COUNT(*)
                FROM episode e
                WHERE e.id_anime = a.id_anime
            ) AS episode,
            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_slug
        FROM anime a
        WHERE a.status = 'Completed'
        ORDER BY a.judul ASC
        LIMIT :limit OFFSET :offset
    ");

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function jumlahAnimeCompleted()
    {
        $this->db->query("
        SELECT COUNT(*) AS total
        FROM {$this->table}
        WHERE status = 'Completed'
    ");

        return $this->db->single()['total'];
    }

    public function getAnimeOngoingPagination($limit, $offset)
    {
        $this->db->query("
        SELECT
            a.*,
            (
                SELECT GROUP_CONCAT(g.nama_genre SEPARATOR ', ')
                FROM anime_genre ag
                JOIN genre g
                    ON ag.id_genre = g.id_genre
                WHERE ag.id_anime = a.id_anime
            ) AS genre,
            (
                SELECT COUNT(*)
                FROM episode e
                WHERE e.id_anime = a.id_anime
            ) AS episode,
            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_slug
        FROM anime a
        WHERE a.status = 'Ongoing'
        ORDER BY a.judul ASC
        LIMIT :limit OFFSET :offset
    ");

        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }

    public function jumlahAnimeOngoing()
    {
        $this->db->query("
        SELECT COUNT(*) AS total
        FROM {$this->table}
        WHERE status='Ongoing'
    ");
        return $this->db->single()['total'];
    }

    public function jumlahAnimeByGenre($slug)
    {
        $this->db->query("
        SELECT COUNT(DISTINCT a.id_anime) AS total
        FROM {$this->table} a
        INNER JOIN anime_genre ag
            ON a.id_anime = ag.id_anime
        INNER JOIN genre g
            ON ag.id_genre = g.id_genre
        WHERE g.slug = :slug
    ");

        $this->db->bind(':slug', $slug);

        return $this->db->single()['total'];
    }

    public function getAnimeByGenrePagination($slug, $limit, $offset)
    {
        $this->db->query("
        SELECT
            a.*,
            (
                SELECT COUNT(*)
                FROM episode e
                WHERE e.id_anime = a.id_anime
            ) AS episode,
            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY nomor_episode ASC
                LIMIT 1
            ) AS episode_slug,
            GROUP_CONCAT(
                DISTINCT g2.nama_genre
                ORDER BY g2.nama_genre
                SEPARATOR ', '
            ) AS genre
        FROM {$this->table} a
        INNER JOIN anime_genre ag
            ON a.id_anime = ag.id_anime
        INNER JOIN genre g
            ON ag.id_genre = g.id_genre
        LEFT JOIN anime_genre ag2
            ON a.id_anime = ag2.id_anime
        LEFT JOIN genre g2
            ON ag2.id_genre = g2.id_genre
        WHERE g.slug = :slug
        GROUP BY a.id_anime
        ORDER BY
            a.rating DESC,
            a.judul ASC
        LIMIT :limit
        OFFSET :offset
    ");

        $this->db->bind(':slug', $slug);
        $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
        $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

        return $this->db->resultSet();
    }
}
