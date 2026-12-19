from rest_framework.routers import DefaultRouter
from .views import (
    ReproductionViewSet,
    GestationViewSet,
    VelageViewSet,
)

router = DefaultRouter()

router.register(
    r'reproductions',
    ReproductionViewSet,
    basename='reproduction'
)

router.register(
    r'gestations',
    GestationViewSet,
    basename='gestation'
)

router.register(
    r'velages',
    VelageViewSet,
    basename='velage'
)

urlpatterns = router.urls
