from rest_framework.routers import DefaultRouter

from .views import (
    CategorieFinanciereViewSet,
    OperationFinanciereViewSet,
)

router = DefaultRouter()

router.register(
    r"categories-financieres",
    CategorieFinanciereViewSet,
    basename="categorie-financiere",
)

router.register(
    r"operations-financieres",
    OperationFinanciereViewSet,
    basename="operation-financiere",
)

urlpatterns = router.urls