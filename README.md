## Q1: Encapsulation (`private` vs `readonly`)

### Difference between `private` and `readonly`
- **`private`** controls **visibility / access scope**: only code inside the class can read or write the property. External code (and subclasses) cannot access it directly.
- **`readonly`** controls **mutability (write-once behavior)**: once a typed property is initialized (typically in the constructor), it cannot be reassigned—even from inside the class. It does **not** by itself hide the property from outside readers (`public readonly` can still be read externally).

### Why `$studentId` is `public readonly` while `$scores` is `private`
- **`public readonly string $studentId`**: A student ID is safe to read publicly as an identifier, and once validated in the constructor it should never be mutated after creation.
- **`private array $scores`**: Scores are internal state that must be guarded by invariants (valid `AAAA 999` course code format, `0–100` range, no duplicate entries) and read through controlled methods like `getScore()`, `getCourseCount()`, `getAverage()`, and `getGrade()`.