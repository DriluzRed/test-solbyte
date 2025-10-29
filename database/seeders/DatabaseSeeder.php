<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Element;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Reader User',
            'email' => 'reader@reader.com',
            'password' => Hash::make('password'),
            'role' => 'reader',
        ]);
        
        $accion = Category::create([
            'name' => 'Acción',
            'slug' => 'accion',
            'description' => 'Películas y series llenas de adrenalina, persecuciones y combates',
        ]);

        $comedia = Category::create([
            'name' => 'Comedia',
            'slug' => 'comedia',
            'description' => 'Contenido humorístico para reír y pasar un buen rato',
        ]);

        $drama = Category::create([
            'name' => 'Drama',
            'slug' => 'drama',
            'description' => 'Historias emotivas y profundas que tocan el corazón',
        ]);

        $cienciaFiccion = Category::create([
            'name' => 'Ciencia Ficción',
            'slug' => 'ciencia-ficcion',
            'description' => 'Mundos futuristas, tecnología avanzada y viajes espaciales',
        ]);

        $terror = Category::create([
            'name' => 'Terror',
            'slug' => 'terror',
            'description' => 'Suspenso, miedo y escalofríos garantizados',
        ]);

        $animacion = Category::create([
            'name' => 'Animación',
            'slug' => 'animacion',
            'description' => 'Películas y series animadas para todas las edades',
        ]);

        $documental = Category::create([
            'name' => 'Documental',
            'slug' => 'documental',
            'description' => 'Contenido educativo sobre la realidad y hechos verídicos',
        ]);

        // Crear elements de ejemplo - ACCIÓN
        Element::create([
            'category_id' => $accion->id,
            'title' => 'Mad Max: Fury Road',
            'director' => 'George Miller',
            'release_year' => 2015,
            'duration' => 120,
            'rating' => 8.1,
            'description' => 'En un futuro apocalíptico, Max se une a Furiosa para escapar de un tirano que controla los recursos de agua.',
        ]);

        Element::create([
            'category_id' => $accion->id,
            'title' => 'John Wick',
            'director' => 'Chad Stahelski',
            'release_year' => 2014,
            'duration' => 101,
            'rating' => 7.4,
            'description' => 'Un asesino retirado vuelve a la acción para vengarse de quienes le quitaron todo.',
        ]);

        Element::create([
            'category_id' => $accion->id,
            'title' => 'The Dark Knight',
            'director' => 'Christopher Nolan',
            'release_year' => 2008,
            'duration' => 152,
            'rating' => 9.0,
            'description' => 'Batman debe enfrentarse al Joker, un criminal psicópata que quiere sumir a Gotham en el caos.',
        ]);

        // COMEDIA
        Element::create([
            'category_id' => $comedia->id,
            'title' => 'Superbad',
            'director' => 'Greg Mottola',
            'release_year' => 2007,
            'duration' => 113,
            'rating' => 7.6,
            'description' => 'Dos mejores amigos intentan disfrutar su última fiesta antes de graduarse.',
        ]);

        Element::create([
            'category_id' => $comedia->id,
            'title' => 'The Grand Budapest Hotel',
            'director' => 'Wes Anderson',
            'release_year' => 2014,
            'duration' => 99,
            'rating' => 8.1,
            'description' => 'Las aventuras de un conserje legendario y su protegido en un famoso hotel europeo.',
        ]);

        // DRAMA
        Element::create([
            'category_id' => $drama->id,
            'title' => 'The Shawshank Redemption',
            'director' => 'Frank Darabont',
            'release_year' => 1994,
            'duration' => 142,
            'rating' => 9.3,
            'description' => 'Dos hombres encarcelados forjan una amistad a lo largo de los años, encontrando consuelo y redención.',
        ]);

        Element::create([
            'category_id' => $drama->id,
            'title' => 'Forrest Gump',
            'director' => 'Robert Zemeckis',
            'release_year' => 1994,
            'duration' => 142,
            'rating' => 8.8,
            'description' => 'La extraordinaria vida de un hombre con un gran corazón que presencia grandes momentos históricos.',
        ]);

        Element::create([
            'category_id' => $drama->id,
            'title' => 'Parasite',
            'director' => 'Bong Joon Ho',
            'release_year' => 2019,
            'duration' => 132,
            'rating' => 8.6,
            'description' => 'Una familia pobre se infiltra en la vida de una familia rica con consecuencias inesperadas.',
        ]);

        // CIENCIA FICCIÓN
        Element::create([
            'category_id' => $cienciaFiccion->id,
            'title' => 'Inception',
            'director' => 'Christopher Nolan',
            'release_year' => 2010,
            'duration' => 148,
            'rating' => 8.8,
            'description' => 'Un ladrón que roba secretos corporativos a través del uso de tecnología de sueños compartidos.',
        ]);

        Element::create([
            'category_id' => $cienciaFiccion->id,
            'title' => 'Interstellar',
            'director' => 'Christopher Nolan',
            'release_year' => 2014,
            'duration' => 169,
            'rating' => 8.6,
            'description' => 'Un equipo de exploradores viaja a través de un agujero de gusano en busca de un nuevo hogar para la humanidad.',
        ]);

        Element::create([
            'category_id' => $cienciaFiccion->id,
            'title' => 'The Matrix',
            'director' => 'Lana Wachowski, Lilly Wachowski',
            'release_year' => 1999,
            'duration' => 136,
            'rating' => 8.7,
            'description' => 'Un programador descubre que la realidad es una simulación creada por máquinas.',
        ]);

        Element::create([
            'category_id' => $cienciaFiccion->id,
            'title' => 'Blade Runner 2049',
            'director' => 'Denis Villeneuve',
            'release_year' => 2017,
            'duration' => 164,
            'rating' => 8.0,
            'description' => 'Un nuevo blade runner descubre un secreto que podría hundir lo que queda de la sociedad.',
        ]);

        // TERROR
        Element::create([
            'category_id' => $terror->id,
            'title' => 'The Conjuring',
            'director' => 'James Wan',
            'release_year' => 2013,
            'duration' => 112,
            'rating' => 7.5,
            'description' => 'Investigadores paranormales ayudan a una familia aterrorizada por una presencia oscura.',
        ]);

        Element::create([
            'category_id' => $terror->id,
            'title' => 'Get Out',
            'director' => 'Jordan Peele',
            'release_year' => 2017,
            'duration' => 104,
            'rating' => 7.7,
            'description' => 'Un joven afroamericano visita la casa de los padres de su novia y descubre un terrible secreto.',
        ]);

        Element::create([
            'category_id' => $terror->id,
            'title' => 'A Quiet Place',
            'director' => 'John Krasinski',
            'release_year' => 2018,
            'duration' => 90,
            'rating' => 7.5,
            'description' => 'Una familia debe vivir en silencio para evitar ser detectada por criaturas que cazan por el sonido.',
        ]);

        // ANIMACIÓN
        Element::create([
            'category_id' => $animacion->id,
            'title' => 'Spirited Away',
            'director' => 'Hayao Miyazaki',
            'release_year' => 2001,
            'duration' => 125,
            'rating' => 8.6,
            'description' => 'Una niña entra en un mundo mágico donde debe trabajar para salvar a sus padres.',
        ]);

        Element::create([
            'category_id' => $animacion->id,
            'title' => 'Toy Story 3',
            'director' => 'Lee Unkrich',
            'release_year' => 2010,
            'duration' => 103,
            'rating' => 8.3,
            'description' => 'Los juguetes de Andy terminan en una guardería donde deben planear su escape.',
        ]);

        Element::create([
            'category_id' => $animacion->id,
            'title' => 'Inside Out',
            'director' => 'Pete Docter',
            'release_year' => 2015,
            'duration' => 95,
            'rating' => 8.1,
            'description' => 'Las emociones de una niña trabajan juntas para ayudarla a adaptarse a su nueva vida.',
        ]);

        Element::create([
            'category_id' => $animacion->id,
            'title' => 'Spider-Man: Into the Spider-Verse',
            'director' => 'Bob Persichetti, Peter Ramsey',
            'release_year' => 2018,
            'duration' => 117,
            'rating' => 8.4,
            'description' => 'Miles Morales se convierte en Spider-Man y conoce a otros Spider-People de diferentes dimensiones.',
        ]);

        // DOCUMENTAL
        Element::create([
            'category_id' => $documental->id,
            'title' => 'Planet Earth II',
            'director' => 'David Attenborough',
            'release_year' => 2016,
            'duration' => 50,
            'rating' => 9.5,
            'description' => 'Una mirada espectacular a la vida silvestre en los hábitats más extraordinarios del planeta.',
        ]);

        Element::create([
            'category_id' => $documental->id,
            'title' => 'Free Solo',
            'director' => 'Elizabeth Chai Vasarhelyi, Jimmy Chin',
            'release_year' => 2018,
            'duration' => 100,
            'rating' => 8.1,
            'description' => 'Sigue a Alex Honnold mientras intenta escalar El Capitán sin cuerdas.',
        ]);

        Element::create([
            'category_id' => $documental->id,
            'title' => 'The Social Dilemma',
            'director' => 'Jeff Orlowski',
            'release_year' => 2020,
            'duration' => 94,
            'rating' => 7.6,
            'description' => 'Expertos en tecnología revelan los peligros de las redes sociales.',
        ]);
    }
}
