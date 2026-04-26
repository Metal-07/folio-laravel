<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\ReadingList;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            ['name' => 'Admin', 'email' => 'admin@folio.com', 'password' => Hash::make('admin123'), 'is_admin' => true]
        );
        UserProfile::firstOrCreate(['user_id' => $admin->id]);

        // Create sample users
        $usersData = [
            ['name' => 'Alice Reader',  'username' => 'alice_reads',    'email' => 'alice@example.com',  'bio' => 'Avid reader of literary fiction and historical novels.'],
            ['name' => 'Ben Bookworm',  'username' => 'bookworm_ben',   'email' => 'ben@example.com',    'bio' => 'I read everything, but especially love sci-fi and fantasy.'],
            ['name' => 'Carol Pages',   'username' => 'carol_pages',    'email' => 'carol@example.com',  'bio' => 'Mystery addict and coffee shop regular.'],
            ['name' => 'Dan Reader',    'username' => 'dan_the_reader', 'email' => 'dan@example.com',    'bio' => 'Former literature teacher. I review what I read.'],
            ['name' => 'Emma Litpicks', 'username' => 'emma_litpicks',  'email' => 'emma@example.com',   'bio' => 'Romance and contemporary fiction are my happy place.'],
        ];

        $users = [];
        foreach ($usersData as $ud) {
            $user = User::firstOrCreate(
                ['username' => $ud['username']],
                ['name' => $ud['name'], 'email' => $ud['email'], 'password' => Hash::make('password123')]
            );
            $profile = UserProfile::firstOrCreate(['user_id' => $user->id]);
            $profile->update(['bio' => $ud['bio'], 'reading_goal' => rand(12, 36)]);
            $users[] = $user;
        }

        // Sample books
        $booksData = [
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'genre' => 'fiction', 'description' => 'A gripping tale of racial injustice and childhood innocence in the American South.', 'published_year' => 1960],
            ['title' => '1984', 'author' => 'George Orwell', 'genre' => 'sci-fi', 'description' => 'A chilling dystopia where Big Brother watches your every move.', 'published_year' => 1949],
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'genre' => 'fiction', 'description' => 'A portrait of the Jazz Age exploring themes of wealth and the American Dream.', 'published_year' => 1925],
            ['title' => 'Dune', 'author' => 'Frank Herbert', 'genre' => 'sci-fi', 'description' => 'An epic science fiction saga set on the desert planet Arrakis.', 'published_year' => 1965],
            ['title' => 'The Hitchhiker\'s Guide to the Galaxy', 'author' => 'Douglas Adams', 'genre' => 'sci-fi', 'description' => 'A hilarious journey through space that begins with Earth\'s demolition.', 'published_year' => 1979],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'genre' => 'romance', 'description' => 'A witty story exploring love, class, and society through the Bennet family.', 'published_year' => 1813],
            ['title' => 'The Name of the Wind', 'author' => 'Patrick Rothfuss', 'genre' => 'fantasy', 'description' => 'A legendary wizard recounts his extraordinary life.', 'published_year' => 2007],
            ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'genre' => 'history', 'description' => 'A sweeping survey of human history from the Stone Age to the Silicon Age.', 'published_year' => 2011],
            ['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'genre' => 'fiction', 'description' => 'A young shepherd\'s journey revealing profound life lessons.', 'published_year' => 1988],
            ['title' => 'Gone Girl', 'author' => 'Gillian Flynn', 'genre' => 'mystery', 'description' => 'On their fifth anniversary, Nick Dunne\'s wife Amy disappears.', 'published_year' => 2012],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'genre' => 'self-help', 'description' => 'Practical strategies for forming good habits and breaking bad ones.', 'published_year' => 2018],
            ['title' => 'The Shadow of the Wind', 'author' => 'Carlos Ruiz Zafón', 'genre' => 'mystery', 'description' => 'Barcelona, 1945: a boy discovers a mysterious book.', 'published_year' => 2001],
        ];

        $allUsers = array_merge($users, [$admin]);
        $books = [];
        foreach ($booksData as $bd) {
            $book = Book::firstOrCreate(
                ['title' => $bd['title']],
                array_merge($bd, ['user_id' => $allUsers[array_rand($allUsers)]->id])
            );
            $books[] = $book;
        }

        // Sample reviews
        $reviewTexts = [
            ['title' => 'Absolutely Unforgettable', 'body' => 'One of the most powerful books I\'ve ever read. The storytelling is masterful and the characters feel completely real.', 'rating' => 5],
            ['title' => 'A Timeless Classic', 'body' => 'This book has earned its place in the literary canon. Every page is beautifully crafted.', 'rating' => 5],
            ['title' => 'Surprisingly Deep', 'body' => 'I picked this up not expecting much, but was completely blown away by the layers of meaning.', 'rating' => 4],
            ['title' => 'Good But Overhyped', 'body' => 'It\'s a well-written book, but I\'m not sure it deserves quite all the praise it receives.', 'rating' => 3],
            ['title' => 'Changed My Perspective', 'body' => 'After finishing this I sat quietly for a long time. It challenged my assumptions.', 'rating' => 5],
            ['title' => 'Excellent Start to Finish', 'body' => 'Gripping from the first page to the last. The pacing is perfect.', 'rating' => 4],
            ['title' => 'Dense but Rewarding', 'body' => 'Takes some work to get into, but the payoff is immense.', 'rating' => 4],
            ['title' => 'A Bit Slow in the Middle', 'body' => 'The beginning and end are fantastic, but the middle section drags a bit.', 'rating' => 3],
        ];

        foreach ($books as $book) {
            $reviewers = array_slice($users, 0, rand(1, 4));
            foreach ($reviewers as $user) {
                if (!Review::where('book_id', $book->id)->where('user_id', $user->id)->exists()) {
                    $rt = $reviewTexts[array_rand($reviewTexts)];
                    Review::create(['book_id' => $book->id, 'user_id' => $user->id, ...$rt]);
                }
            }
        }

        // Reading list entries
        $statuses = ['want', 'reading', 'read'];
        foreach ($users as $user) {
            $sample = array_slice($books, 0, rand(3, 6));
            foreach ($sample as $book) {
                ReadingList::firstOrCreate(
                    ['user_id' => $user->id, 'book_id' => $book->id],
                    ['status' => $statuses[array_rand($statuses)]]
                );
            }
        }

        $this->command->info('✅ Folio seeded! Admin: admin/admin123 | User: alice_reads/password123');
    }
}
