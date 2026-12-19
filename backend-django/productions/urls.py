from rest_framework.routers import DefaultRouter
from .views import ProductionLaitViewSet

router = DefaultRouter()

router.register(
    r'productions-lait',
    ProductionLaitViewSet,
    basename='production-lait'
)

urlpatterns = router.urls
