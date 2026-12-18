@include('errors.minimal-luxury', [
    'code' => '403',
    'heading' => 'Access Restricted',
    'message' => (!empty($exception) && $exception->getMessage())
        ? $exception->getMessage()
        : 'You do not have permission to view or modify this protected atelier resource.',
])
