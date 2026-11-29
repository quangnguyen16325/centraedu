# Backend Architecture Rule

- Must follow architecture:
1. Controller → Handler → Service → Repository
2. Controller → Handler → Repository

- Rules:
    - Controller ONLY calls Handler
    - Handler can call Service or Repository
    - Service can call Repository
    - NEVER call Controller from Handler/Service/Repository
    - NEVER call another Controller inside Controller
    - NO business logic in Controller

- All Handler/Service MUST be defined as separate classes following the architecture

- Dependency injection MUST use constructor property promotion:

```php
public function __construct(
    private readonly ChuongTrinhHandler $handler
) {
}